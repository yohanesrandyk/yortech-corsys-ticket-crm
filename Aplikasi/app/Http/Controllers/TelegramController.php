<?php

namespace App\Http\Controllers;

use App\Models\Flow;
use App\Models\History;
use App\Models\Module;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\Type;
use App\Models\User;
use App\Services\FlowService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramController extends Controller
{
    private const WIZARD_TTL_MINUTES = 30;

    private const CALLBACK_CANCEL = 'wiz_cancel';

    private string $apiBase;

    public function __construct()
    {
        $token = config('services.telegram.bot_token');
        $this->apiBase = "https://api.telegram.org/bot{$token}";
    }

    public function index(Request $request): \Illuminate\View\View
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermission($ticketUser, User::PERMISSION_TELEGRAM_VIEW);

        return view('telegram.index', [
            'ticketUser' => $ticketUser,
            'botUsername' => config('services.telegram.bot_username'),
            'isLinked' => ! empty($ticketUser->telegram_chat_id),
        ]);
    }

    public function webhook(Request $request): Response
    {
        $update = $request->all();

        try {
            if (isset($update['message']['text'])) {
                $this->handleMessage($update['message']);
            } elseif (isset($update['callback_query'])) {
                Log::info('Telegram callback_query received', ['data' => $update['callback_query']['data'] ?? null]);
                $this->handleCallback($update['callback_query']);
            } else {
                Log::info('Telegram unknown update type', ['keys' => array_keys($update)]);
            }
        } catch (\Throwable $e) {
            Log::error('Telegram webhook error: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
        }

        return response('OK');
    }

    protected function handleMessage(array $message): void
    {
        $chatId = $message['chat']['id'];
        $text = trim($message['text'] ?? '');

        if ($text === '') {
            return;
        }

        if (str_starts_with($text, '/link ')) {
            $this->handleLinkCommand($chatId, $text);
            return;
        }

        if ($text === '/unlink') {
            $this->handleUnlinkCommand($chatId);
            return;
        }

        if (str_starts_with($text, '/start')) {
            $this->handleStartCommand($chatId);
            return;
        }

        if ($text === '/cancel') {
            $this->clearWizard($chatId);
            $this->sendMessage($chatId, 'Operasi dibatalkan.');
            return;
        }

        if ($text === '/newticket') {
            $this->startNewTicketWizard($chatId);
            return;
        }

        if ($text === '/status') {
            $this->handleStatusCommand($chatId);
            return;
        }

        $wizard = $this->getWizard($chatId);
        if ($wizard !== null) {
            $this->handleWizard($chatId, $text, $wizard);
        }
    }

    protected function handleCallback(array $callbackQuery): void
    {
        $chatId = $callbackQuery['message']['chat']['id'];
        $data = $callbackQuery['data'] ?? '';

        $this->answerCallbackQuery($callbackQuery['id']);
        $this->clearInlineKeyboard($callbackQuery['message'] ?? []);

        if ($data === self::CALLBACK_CANCEL) {
            $this->clearWizard($chatId);
            $this->sendMessage($chatId, 'Operasi dibatalkan.');
            return;
        }

        if (str_starts_with($data, 'ticket_close_')) {
            $this->handleTicketCloseCallback($chatId, (int) substr($data, 13));
            return;
        }

        if (str_starts_with($data, 'ticket_rehandle_')) {
            $this->handleTicketRehandleCallback($chatId, (int) substr($data, 16));
            return;
        }

        if (str_starts_with($data, 'ticket_rate_skip_')) {
            $this->handleTicketRateSkipCallback($chatId, (int) substr($data, 17));
            return;
        }

        if (str_starts_with($data, 'ticket_rate_')) {
            [$ticketId, $rating] = array_pad(explode('_', substr($data, 12), 2), 2, null);
            $this->handleTicketRateCallback($chatId, (int) $ticketId, (int) $rating);
            return;
        }

        $wizard = $this->getWizard($chatId);

        if (str_starts_with($data, 'wiz_proj_')) {
            $this->handleProjectSelection($chatId, (int) substr($data, 9), $wizard);
            return;
        }

        if (str_starts_with($data, 'wiz_mod_')) {
            $this->handleModuleSelection($chatId, (int) substr($data, 8), $wizard);
            return;
        }

        if (str_starts_with($data, 'wiz_type_')) {
            $this->handleTypeSelection($chatId, (int) substr($data, 9), $wizard);
        }
    }

    protected function handleWizard(int|string $chatId, string $text, array $wizard): void
    {
        if (($wizard['step'] ?? null) === 'enter_subject') {
            if (mb_strlen($text) < 3) {
                $this->sendMessage($chatId, 'Subjek terlalu pendek. Masukkan minimal 3 karakter.');
                return;
            }

            $wizard['subject'] = $text;
            $wizard['step'] = 'enter_description';
            $this->putWizard($chatId, $wizard);

            $this->sendMessage(
                $chatId,
                "Subjek: <b>{$text}</b>\n\nMasukkan <b>deskripsi</b> ticket:\nKetik /cancel untuk membatalkan."
            );
            return;
        }

        if (($wizard['step'] ?? null) !== 'enter_description') {
            return;
        }

        $user = User::find($wizard['user_id'] ?? null);
        if (! $user) {
            $this->clearWizard($chatId);
            $this->sendMessage($chatId, 'Sesi tidak valid. Silakan mulai ulang dengan /newticket');
            return;
        }

        $ticket = new Ticket();
        $ticket->ticketid = $this->generatePrefixedId(Ticket::query(), 'code', 'T', 8);
        $ticket->project_id = $wizard['project_id'];
        $ticket->module_id = $wizard['module_id'];
        $ticket->issue_type_id = $wizard['type_id'];
        $ticket->subjek = $wizard['subject'];
        $ticket->keterangan = $text;
        $ticket->rate = 0;
        $ticket->user_create = $user->id;
        $ticket->flow_id = null;
        $ticket->dateline = null;
        $ticket->user_handle = null;
        $ticket->user_handle_1 = null;
        $this->applyAudit($ticket, $user, true);
        $ticket->save();

        $history = new History([
            'ticket_id' => $ticket->id,
            'user' => $user->id,
            'keterangan' => 'Client '.$user->nama.' membuat ticket via Telegram',
            'flow_id' => null,
        ]);
        $this->applyAudit($history, $user, true);
        $history->save();

        $this->clearWizard($chatId);

        $this->sendMessage(
            $chatId,
            "<b>Ticket berhasil dibuat!</b>\n\nID: <code>{$ticket->ticketid}</code>\nSubjek: {$ticket->subjek}\n\nTim support akan segera menangani ticket Anda."
        );
    }

    public function notifyClientTicketDone(Ticket $ticket): void
    {
        $creator = $ticket->creator ?? User::find($ticket->created_by);
        if (! $creator || ! $creator->telegram_chat_id) {
            return;
        }

        $handler = $ticket->handler ?? User::find($ticket->assigned_user_id);

        $this->sendMessage(
            (int) $creator->telegram_chat_id,
            "<b>Ticket Selesai Dikerjakan!</b>\n\nID: <code>{$ticket->ticketid}</code>\nSubjek: {$ticket->subjek}\nDikerjakan oleh: ".($handler?->nama ?? '-')."\n\nPilih aksi berikut:",
            [
                'inline_keyboard' => [
                    [
                        ['text' => 'Tutup Ticket', 'callback_data' => 'ticket_close_'.$ticket->id],
                        ['text' => 'Re-handle', 'callback_data' => 'ticket_rehandle_'.$ticket->id],
                    ],
                ],
            ]
        );
    }

    public function notifyClientTicketClosed(Ticket $ticket): void
    {
        $creator = $ticket->creator ?? User::find($ticket->created_by);
        if (! $creator || ! $creator->telegram_chat_id) {
            return;
        }

        $ratingInfo = $ticket->rate
            ? 'Rating yang Anda berikan: '.str_repeat('*', (int) $ticket->rate)." ({$ticket->rate}/5)"
            : 'Jika belum, Anda dapat memberikan rating di aplikasi.';

        $this->sendMessage(
            (int) $creator->telegram_chat_id,
            "<b>Ticket Berhasil Ditutup!</b>\n\nID: <code>{$ticket->ticketid}</code>\nSubjek: {$ticket->subjek}\n\n{$ratingInfo}\n\nTerima kasih telah menggunakan layanan support kami."
        );
    }

    protected function handleLinkCommand(int|string $chatId, string $text): void
    {
        $parts = preg_split('/\s+/', trim(substr($text, 6)), 2);
        $email = strtolower(trim($parts[0] ?? ''));
        $password = trim($parts[1] ?? '');

        if ($email === '' || $password === '') {
            $this->sendMessage($chatId, "Format perintah salah.\n\nGunakan: <code>/link email@anda.com password</code>");
            return;
        }

        $appUser = User::where('email', $email)->first();

        if (! $appUser || ! $appUser->verifyPassword($password)) {
            $this->sendMessage($chatId, 'Email atau password salah. Pastikan data yang dimasukkan sesuai akun sistem.');
            return;
        }

        $existing = User::where('telegram_chat_id', $chatId)
            ->where('id', '!=', $appUser->id)
            ->first();

        if ($existing) {
            $this->sendMessage(
                $chatId,
                "Akun Telegram ini sudah terhubung ke akun lain (<b>{$existing->nama}</b>).\nSatu akun Telegram hanya dapat dihubungkan ke satu akun sistem."
            );
            return;
        }

        if ($appUser->telegram_chat_id && (string) $appUser->telegram_chat_id !== (string) $chatId) {
            $this->sendMessage($chatId, "Akun <b>{$appUser->nama}</b> sudah terhubung ke akun Telegram lain. Hubungi admin.");
            return;
        }

        $appUser->telegram_chat_id = $chatId;
        $appUser->save();

        $this->sendMessage(
            $chatId,
            "<b>Akun berhasil dihubungkan!</b>\n\nHalo, <b>{$appUser->nama}</b>!\n\nAnda akan menerima notifikasi Telegram setiap ada update pada ticket Anda.\n\nUntuk memutus koneksi ketik: <code>/unlink</code>"
        );
    }

    protected function handleUnlinkCommand(int|string $chatId): void
    {
        $linked = $this->findLinkedUser($chatId);
        if (! $linked) {
            $this->sendMessage($chatId, 'Tidak ada akun yang terhubung ke Telegram ini.');
            return;
        }

        $linked->telegram_chat_id = null;
        $linked->save();

        $this->sendMessage(
            $chatId,
            "Akun <b>{$linked->nama}</b> berhasil diputuskan dari Telegram ini.\nUntuk menghubungkan ulang ketik: <code>/link email@anda.com</code>"
        );
    }

    protected function handleStartCommand(int|string $chatId): void
    {
        $user = $this->findLinkedUser($chatId);

        if (! $user) {
            $this->sendMessage(
                $chatId,
                "Selamat datang di <b>CorSys Ticket Support</b>!\n\nHubungkan akun Anda dengan perintah:\n<code>/link email@anda.com password</code>"
            );
            return;
        }

        $clientCommands = $user->isClientSide()
            ? "\n/newticket - Buat ticket baru\n/status - Cek status ticket terakhir"
            : '';

        $this->sendMessage(
            $chatId,
            "Halo, <b>{$user->nama}</b>! Akun Anda sudah terhubung.\n\nPerintah yang tersedia:{$clientCommands}\n/unlink - Putus koneksi akun"
        );
    }

    protected function startNewTicketWizard(int|string $chatId): void
    {
        $user = $this->requireClientUser($chatId);
        if (! $user) {
            return;
        }

        $projects = Project::where('client_id', $user->clientid)->orderBy('name')->get();
        if ($projects->isEmpty()) {
            $this->sendMessage($chatId, 'Tidak ada project yang terdaftar untuk akun Anda. Hubungi admin.');
            return;
        }

        $this->putWizard($chatId, [
            'step' => 'select_project',
            'user_id' => $user->id,
        ]);

        $this->sendMessage(
            $chatId,
            "<b>Buat Ticket Baru</b>\n\nPilih project:",
            $this->buildInlineKeyboard($projects, 'wiz_proj_')
        );
    }

    protected function handleStatusCommand(int|string $chatId): void
    {
        $user = $this->requireClientUser($chatId);
        if (! $user) {
            return;
        }

        $ticket = Ticket::where('created_by', $user->id)->orderByDesc('created_at')->first();
        if (! $ticket) {
            $this->sendMessage($chatId, 'Belum ada ticket yang pernah dibuat.');
            return;
        }

        $handler = $ticket->assigned_user_id ? User::find($ticket->assigned_user_id) : null;

        $this->sendMessage(
            $chatId,
            "<b>Status Ticket Terakhir</b>\n\nID: <code>{$ticket->ticketid}</code>\nSubjek: {$ticket->subjek}\nStatus: {$ticket->stateLabel()}\nHandler: ".($handler?->nama ?? 'Belum ditugaskan')."\n\nUntuk detail lengkap buka aplikasi web CorSys Ticket."
        );
    }

    protected function handleTicketCloseCallback(int|string $chatId, int $ticketId): void
    {
        $user = $this->requireClientUser($chatId);
        if (! $user) {
            return;
        }

        $ticket = $this->findOwnedTicket($ticketId, $user);
        if (! $ticket) {
            $this->sendMessage($chatId, 'Ticket tidak ditemukan atau bukan milik Anda.');
            return;
        }

        $result = $this->applyTicketFlowByAction($ticket, $user, 'close_ticket');
        if (! $result) {
            $this->sendMessage($chatId, 'Ticket belum dapat ditutup dari status saat ini.');
            return;
        }

        $ticket->refresh();

        $this->sendMessage(
            $chatId,
            "<b>Ticket berhasil ditutup!</b>\n\nID: <code>{$ticket->ticketid}</code>\nSubjek: {$ticket->subjek}\n\nBerikan rating kepuasan Anda:",
            $this->buildRatingKeyboard($ticket->id)
        );
    }

    protected function handleTicketRehandleCallback(int|string $chatId, int $ticketId): void
    {
        $user = $this->requireClientUser($chatId);
        if (! $user) {
            return;
        }

        $ticket = $this->findOwnedTicket($ticketId, $user);
        if (! $ticket) {
            $this->sendMessage($chatId, 'Ticket tidak ditemukan atau bukan milik Anda.');
            return;
        }

        $result = $this->applyTicketFlowByAction($ticket, $user, 'request_rehandle', [
            'keterangan' => 'Client meminta ticket untuk di-handle ulang via Telegram.',
        ]);

        if (! $result) {
            $this->sendMessage($chatId, 'Ticket belum dapat dikembalikan untuk re-handle dari status saat ini.');
            return;
        }

        $ticket->refresh();

        $this->sendMessage(
            $chatId,
            "<b>Ticket dikirim untuk re-handle.</b>\n\nID: <code>{$ticket->ticketid}</code>\nSubjek: {$ticket->subjek}\nStatus: {$ticket->stateLabel()}"
        );
    }

    protected function handleTicketRateCallback(int|string $chatId, int $ticketId, int $rating): void
    {
        $user = $this->requireClientUser($chatId);
        if (! $user) {
            return;
        }

        if ($rating < 1 || $rating > 5) {
            $this->sendMessage($chatId, 'Rating tidak valid.');
            return;
        }

        $ticket = $this->findOwnedTicket($ticketId, $user);
        if (! $ticket) {
            $this->sendMessage($chatId, 'Ticket tidak ditemukan atau bukan milik Anda.');
            return;
        }

        $result = $this->applyTicketFlowByAction($ticket, $user, 'rate_ticket', [
            'rating' => $rating,
        ]);

        if (! $result) {
            $this->sendMessage($chatId, 'Rating belum dapat dikirim untuk ticket ini.');
            return;
        }

        $ticket->refresh();

        $this->sendMessage(
            $chatId,
            "<b>Terima kasih atas rating Anda!</b>\n\nID: <code>{$ticket->ticketid}</code>\nRating: {$rating}/5"
        );
    }

    protected function handleTicketRateSkipCallback(int|string $chatId, int $ticketId): void
    {
        $user = $this->requireClientUser($chatId);
        if (! $user) {
            return;
        }

        $ticket = $this->findOwnedTicket($ticketId, $user);
        if (! $ticket) {
            $this->sendMessage($chatId, 'Ticket tidak ditemukan atau bukan milik Anda.');
            return;
        }

        $this->sendMessage(
            $chatId,
            "Terima kasih. Ticket <code>{$ticket->ticketid}</code> sudah ditutup."
        );
    }

    protected function handleProjectSelection(int|string $chatId, int $projectId, ?array $wizard): void
    {
        if (! $this->wizardStepMatches($wizard, 'select_project')) {
            $this->sendInactiveWizardMessage($chatId);
            return;
        }

        $user = User::find($wizard['user_id']);
        $project = Project::where('id', $projectId)
            ->where('client_id', $user?->clientid)
            ->first();

        if (! $project) {
            $this->sendMessage($chatId, 'Project tidak valid.');
            return;
        }

        $modules = Module::orderBy('name')->get();
        if ($modules->isEmpty()) {
            $this->sendMessage($chatId, 'Belum ada modul yang tersedia. Hubungi admin.');
            return;
        }

        $wizard['project_id'] = $projectId;
        $wizard['step'] = 'select_module';
        $this->putWizard($chatId, $wizard);

        $this->sendMessage(
            $chatId,
            "Project: <b>{$project->name}</b>\n\nPilih modul:",
            $this->buildInlineKeyboard($modules, 'wiz_mod_')
        );
    }

    protected function handleModuleSelection(int|string $chatId, int $moduleId, ?array $wizard): void
    {
        if (! $this->wizardStepMatches($wizard, 'select_module')) {
            $this->sendInactiveWizardMessage($chatId);
            return;
        }

        $module = Module::find($moduleId);
        if (! $module) {
            $this->sendMessage($chatId, 'Modul tidak valid.');
            return;
        }

        $types = Type::orderBy('name')->get();
        if ($types->isEmpty()) {
            $this->sendMessage($chatId, 'Belum ada tipe ticket. Hubungi admin.');
            return;
        }

        $wizard['module_id'] = $moduleId;
        $wizard['step'] = 'select_type';
        $this->putWizard($chatId, $wizard);

        $this->sendMessage(
            $chatId,
            "Modul: <b>{$module->name}</b>\n\nPilih tipe ticket:",
            $this->buildInlineKeyboard($types, 'wiz_type_')
        );
    }

    protected function handleTypeSelection(int|string $chatId, int $typeId, ?array $wizard): void
    {
        if (! $this->wizardStepMatches($wizard, 'select_type')) {
            $this->sendInactiveWizardMessage($chatId);
            return;
        }

        $type = Type::find($typeId);
        if (! $type) {
            $this->sendMessage($chatId, 'Tipe ticket tidak valid.');
            return;
        }

        $wizard['type_id'] = $typeId;
        $wizard['step'] = 'enter_subject';
        $this->putWizard($chatId, $wizard);

        $this->sendMessage(
            $chatId,
            "Tipe: <b>{$type->name}</b>\n\nMasukkan <b>subjek</b> ticket:\nKetik /cancel untuk membatalkan."
        );
    }

    protected function requireClientUser(int|string $chatId): ?User
    {
        $user = $this->findLinkedUser($chatId);
        if (! $user) {
            $this->sendMessage($chatId, 'Akun belum terhubung. Gunakan /link email@anda.com');
            return null;
        }

        if (! $user->isClientSide()) {
            $this->sendMessage($chatId, 'Perintah ini hanya tersedia untuk pengguna Client.');
            return null;
        }

        return $user;
    }

    protected function findLinkedUser(int|string $chatId): ?User
    {
        return User::where('telegram_chat_id', $chatId)->first();
    }

    protected function findOwnedTicket(int $ticketId, User $user): ?Ticket
    {
        return Ticket::where('id', $ticketId)
            ->where('created_by', $user->id)
            ->first();
    }

    protected function buildInlineKeyboard(iterable $items, string $callbackPrefix): array
    {
        $buttons = collect($items)
            ->map(fn ($item) => [[
                'text' => $item->name,
                'callback_data' => $callbackPrefix.$item->id,
            ]])
            ->values()
            ->toArray();

        $buttons[] = [[
            'text' => 'Batal',
            'callback_data' => self::CALLBACK_CANCEL,
        ]];

        return ['inline_keyboard' => $buttons];
    }

    protected function buildRatingKeyboard(int $ticketId): array
    {
        return [
            'inline_keyboard' => [
                [
                    ['text' => '1', 'callback_data' => "ticket_rate_{$ticketId}_1"],
                    ['text' => '2', 'callback_data' => "ticket_rate_{$ticketId}_2"],
                    ['text' => '3', 'callback_data' => "ticket_rate_{$ticketId}_3"],
                    ['text' => '4', 'callback_data' => "ticket_rate_{$ticketId}_4"],
                    ['text' => '5', 'callback_data' => "ticket_rate_{$ticketId}_5"],
                ],
                [
                    ['text' => 'Lewati', 'callback_data' => "ticket_rate_skip_{$ticketId}"],
                ],
            ],
        ];
    }

    protected function wizardCacheKey(int|string $chatId): string
    {
        return "telegram_wizard_{$chatId}";
    }

    protected function getWizard(int|string $chatId): ?array
    {
        return Cache::get($this->wizardCacheKey($chatId));
    }

    protected function putWizard(int|string $chatId, array $wizard): void
    {
        Cache::put($this->wizardCacheKey($chatId), $wizard, now()->addMinutes(self::WIZARD_TTL_MINUTES));
    }

    protected function clearWizard(int|string $chatId): void
    {
        Cache::forget($this->wizardCacheKey($chatId));
    }

    protected function wizardStepMatches(?array $wizard, string $step): bool
    {
        return $wizard !== null && ($wizard['step'] ?? null) === $step;
    }

    protected function sendInactiveWizardMessage(int|string $chatId): void
    {
        $this->sendMessage($chatId, 'Sesi tidak aktif. Ketik /newticket untuk memulai.');
    }

    protected function answerCallbackQuery(string $callbackId): void
    {
        Http::post("{$this->apiBase}/answerCallbackQuery", [
            'callback_query_id' => $callbackId,
        ]);
    }

    protected function clearInlineKeyboard(array $message): void
    {
        $chatId = $message['chat']['id'] ?? null;
        $messageId = $message['message_id'] ?? null;

        if (! $chatId || ! $messageId) {
            return;
        }

        Http::post("{$this->apiBase}/editMessageReplyMarkup", [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'reply_markup' => json_encode(['inline_keyboard' => []]),
        ]);
    }

    protected function sendMessage(int|string $chatId, string $text, ?array $replyMarkup = null): void
    {
        $payload = [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
        ];

        if ($replyMarkup !== null) {
            $payload['reply_markup'] = json_encode($replyMarkup);
        }

        Http::post("{$this->apiBase}/sendMessage", $payload);
    }

    protected function applyTicketFlowByAction(Ticket $ticket, User $user, string $actionKey, array $payload = []): ?array
    {
        $flow = Flow::query()
            ->where('action_key', $actionKey)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->first();

        if (! $flow) {
            return null;
        }

        $flowService = app(FlowService::class);

        try {
            $authorizedFlow = $flowService->resolveAuthorizedFlow($user, $ticket, $flow->code);
        } catch (\Throwable) {
            return null;
        }

        if (! $authorizedFlow) {
            return null;
        }

        $result = $flowService->applyFlow($authorizedFlow, $ticket, $user, $payload);
        $this->applyAudit($ticket, $user);
        $ticket->save();

        $history = new History([
            'ticket_id' => $ticket->id,
            'user' => $user->id,
            'keterangan' => $result['history_note'],
            'flow_id' => $result['current_flow_id'],
            'prev_flow_id' => $result['previous_flow_id'],
        ]);
        $this->applyAudit($history, $user, true);
        $history->save();

        return $result;
    }
}
