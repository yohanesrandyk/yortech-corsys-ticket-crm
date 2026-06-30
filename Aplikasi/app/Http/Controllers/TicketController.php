<?php

namespace App\Http\Controllers;

use App\Models\Flow;
use App\Models\Client;
use App\Models\History;
use App\Models\Image;
use App\Models\Invoice;
use App\Models\Module;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\Type;
use App\Models\User;
use App\Services\DataScopeService;
use App\Services\FlowService;
use App\Exports\FeedbackReportExport;
use App\Exports\TicketReportExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermission($ticketUser, User::PERMISSION_TICKET_VIEW);

        $tickets = $this->ticketQuery($request, $ticketUser)->get();
        $selectedClientId = $request->filled('client') ? $request->integer('client') : null;
        $projectOptions = Project::query()
            ->when($ticketUser->clientid, fn ($query) => $query->where('client_id', $ticketUser->clientid))
            ->when($selectedClientId, fn ($query) => $query->where('client_id', $selectedClientId))
            ->orderBy('name')
            ->get();

        return view('tickets.index', [
            'ticketUser' => $ticketUser,
            'tickets' => $tickets,
            'clients' => Client::orderBy('name')->get(),
            'projectOptions' => $projectOptions,
            'modules' => Module::orderBy('name')->get(),
            'statuses' => $this->ticketStatuses(),
            'filters' => $request->only(['client', 'project', 'subjek', 'modul', 'status']),
        ]);
    }

    public function create(Request $request): View
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermission($ticketUser, User::PERMISSION_TICKET_CREATE);

        $selectedClientId = $ticketUser->clientid ?: ($request->filled('client') ? $request->integer('client') : null);

        $projects = Project::query()
            ->with('client')
            ->when($selectedClientId, fn ($query) => $query->where('client_id', $selectedClientId))
            ->orderBy('name')
            ->get();

        $selectedProjectCode = (string) $request->query('project', old('projectid', ''));
        $selectedProject = $projects->firstWhere('code', $selectedProjectCode) ?: $projects->first();

        $modules = Module::orderBy('name')->get();

        return view('tickets.create', [
            'ticketUser' => $ticketUser,
            'projects' => $projects,
            'modules' => $modules,
            'types' => Type::orderBy('description')->orderBy('name')->get(),
            'ticketNumber' => $this->generatePrefixedId(Ticket::query(), 'code', 'T', 8),
            'selectedClientId' => $selectedClientId,
            'selectedProjectCode' => $selectedProject?->code,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermission($ticketUser, User::PERMISSION_TICKET_CREATE);

        $payload = $request->validate([
            'projectid' => ['required', 'string', 'exists:projects,code'],
            'modulid' => ['required', 'string', 'exists:modules,code'],
            'jns_ticket' => ['required', 'string', 'exists:issue_types,code'],
            'subjek' => ['required', 'string', 'max:255'],
            'keterangan' => ['required', 'string'],
            'gambar.*' => ['nullable', 'file', 'max:5120'],
        ]);

        $ticket = new Ticket();
        $ticket->ticketid = $this->generatePrefixedId(Ticket::query(), 'code', 'T', 8);
        $ticket->project_id = Project::where('code', $payload['projectid'])->value('id');
        $ticket->module_id = Module::where('code', $payload['modulid'])->value('id');
        $ticket->issue_type_id = Type::where('code', $payload['jns_ticket'])->value('id');
        $ticket->keterangan = $payload['keterangan'];
        $ticket->subjek = $payload['subjek'];
        $ticket->rate = 0;
        $ticket->user_create = $ticketUser->id;
        $ticket->flow_id = null; // Open state — no flow applied yet
        $ticket->dateline = null;
        $ticket->user_handle = null;
        $ticket->user_handle_1 = null;
        $this->applyAudit($ticket, $ticketUser, true);
        $ticket->save();

        $history = new History([
            'ticket_id'   => $ticket->id,
            'user'        => $ticketUser->id,
            'keterangan'  => 'Client '.$ticketUser->nama.' membuat ticket',
            'flow_id'     => null,
        ]);
        $this->applyAudit($history, $ticketUser, true);
        $history->save();

        $this->storeAttachments($request, $ticket->ticketid, $ticketUser->id);

        return redirect()->route('tickets.index')->with('ticket_success', 'Ticket berhasil dibuat dengan ID '.$ticket->ticketid.'.');
    }

    public function show(Request $request, string $ticketId): View
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermission($ticketUser, User::PERMISSION_TICKET_VIEW);
        $ticket = $this->findAuthorizedTicket($ticketId, $ticketUser);

        return view('tickets.show', [
            'ticketUser' => $ticketUser,
            'ticket' => $ticket->load([
                'project.client',
                'module',
                'type',
                'creator',
                'handler',
                'checker',
                'approver',
                'attachments',
                'histories.userData',
                'histories.attachments',
            ]),
            'itUsers' => User::whereHas('roles', fn ($query) => $query->where('code', User::ROLE_ENGINEER))->orderBy('name')->get(),
            'projects' => Project::orderBy('name')->get(),
            'modules' => Module::orderBy('name')->get(),
            'types' => Type::orderBy('description')->orderBy('name')->get(),
            'statuses' => $this->ticketStatuses(),
            'availableFlows' => app(FlowService::class)->getAvailableFlows($ticketUser, $ticket),
        ]);
    }

    public function edit(Request $request, string $ticketId): View
    {
        return $this->show($request, $ticketId);
    }

    public function update(Request $request, string $ticketId): RedirectResponse
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermission($ticketUser, User::PERMISSION_TICKET_VIEW);
        $ticket = $this->findAuthorizedTicket($ticketId, $ticketUser);

        $payload = $request->validate([
            'flow_code'        => ['nullable', 'string', 'exists:flows,code'],
            'keterangan'       => ['nullable', 'string'],
            'mandays'          => ['nullable', 'integer', 'min:0'],
            'rating'           => ['nullable', 'integer', 'min:1', 'max:5'],
            'assigned_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'gambar.*'         => ['nullable', 'file', 'max:5120'],
        ]);

        $hasUpdate = filled($payload['flow_code'] ?? null)
            || filled($payload['keterangan'] ?? null)
            || filled($payload['mandays'] ?? null)
            || filled($payload['rating'] ?? null);

        if (! $hasUpdate) {
            return redirect()->route('tickets.show', $ticket->ticketid)->with('ticket_error', 'Tidak ada perubahan yang dikirim.');
        }

        $flowService = app(FlowService::class);
        $flow = $flowService->resolveAuthorizedFlow($ticketUser, $ticket, $payload['flow_code'] ?? null);
        if (! $flow) {
            return redirect()->route('tickets.show', $ticket->ticketid)->with('ticket_error', 'Flow ticket wajib dipilih.');
        }

        $result = $flowService->applyFlow($flow, $ticket, $ticketUser, $payload);

        $this->applyAudit($ticket, $ticketUser);
        $ticket->save();

        $history = new History([
            'ticket_id'       => $ticket->id,
            'user'            => $ticketUser->id,
            'keterangan'      => $result['history_note'],
            'flow_id'         => $result['current_flow_id'],
            'prev_flow_id'    => $result['previous_flow_id'],
        ]);
        $this->applyAudit($history, $ticketUser, true);
        $history->save();

        $this->storeAttachments($request, $ticket->ticketid, $ticketUser->id, $history->id);

        $tg = app(TelegramController::class);
        if ($result['notify_key'] === 'done') {
            $tg->notifyClientTicketDone($ticket);
        } elseif ($result['notify_key'] === 'closed') {
            $tg->notifyClientTicketClosed($ticket->fresh(['creator', 'handler']));
        }

        return redirect()->route('tickets.show', $ticket->ticketid)->with('ticket_success', 'Ticket berhasil diperbarui.');
    }

    public function adminUpdate(Request $request, string $ticketId): RedirectResponse
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizeAnyRole($ticketUser, [User::ROLE_ADMIN]);

        $ticket = $this->findAuthorizedTicket($ticketId, $ticketUser);

        $payload = $request->validate([
            'flag_ticket'      => ['nullable', 'string', 'in:open,on_handle,done_it,rehandle,closed'],
            'project_id'       => ['nullable', 'integer', 'exists:projects,id'],
            'module_id'        => ['nullable', 'integer', 'exists:modules,id'],
            'issue_type_id'    => ['nullable', 'integer', 'exists:issue_types,id'],
            'subjek'           => ['nullable', 'string', 'max:255'],
            'keterangan'       => ['nullable', 'string'],
            'assigned_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'mandays'          => ['nullable', 'integer', 'min:0'],
            'date_closed'      => ['nullable', 'date'],
            'rate'             => ['nullable', 'integer', 'min:0', 'max:5'],
        ]);

        $previousFlowId = $ticket->flow_id;

        if (array_key_exists('flag_ticket', $payload) && filled($payload['flag_ticket'])) {
            $actionKey = match ($payload['flag_ticket']) {
                'on_handle' => 'assign_ticket',
                'done_it'   => 'mark_done',
                'rehandle'  => 'request_rehandle',
                'closed'    => 'close_ticket',
                default     => null, // 'open' → flow_id = null
            };
            $ticket->flow_id = $actionKey
                ? Flow::where('action_key', $actionKey)->orderBy('sort_order')->value('id')
                : null;
        }
        $ticket->project_id      = $payload['project_id'] ?? $ticket->project_id;
        $ticket->module_id       = $payload['module_id'] ?? $ticket->module_id;
        $ticket->issue_type_id   = $payload['issue_type_id'] ?? $ticket->issue_type_id;
        $ticket->subjek          = filled($payload['subjek'] ?? null) ? $payload['subjek'] : $ticket->subjek;
        $ticket->keterangan      = filled($payload['keterangan'] ?? null) ? $payload['keterangan'] : $ticket->keterangan;
        $ticket->user_handle     = array_key_exists('assigned_user_id', $payload) ? $payload['assigned_user_id'] : $ticket->user_handle;
        $ticket->hari_mandays    = $payload['mandays'] !== null ? (int) $payload['mandays'] : $ticket->hari_mandays;
        $ticket->date_closed     = array_key_exists('date_closed', $payload) ? ($payload['date_closed'] ?: null) : $ticket->date_closed;
        $ticket->rate            = isset($payload['rate']) ? (int) $payload['rate'] : $ticket->rate;

        $this->applyAudit($ticket, $ticketUser);
        $ticket->save();

        $history = new History([
            'ticket_id'    => $ticket->id,
            'user'         => $ticketUser->id,
            'keterangan'   => 'Data ticket diperbarui langsung oleh Admin '.$ticketUser->nama.'.',
            'flow_id'      => $ticket->flow_id,
            'prev_flow_id' => $previousFlowId,
        ]);
        $this->applyAudit($history, $ticketUser, true);
        $history->save();

        return redirect()->route('tickets.show', $ticket->ticketid)
            ->with('ticket_success', 'Ticket berhasil diperbarui.');
    }

    public function destroy(Request $request, string $ticketId): RedirectResponse
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermission($ticketUser, User::PERMISSION_TICKET_DELETE);
        $ticket = $this->findAuthorizedTicket($ticketId, $ticketUser);

        $ticket->delete();

        return redirect()->route('tickets.index')->with('ticket_success', 'Ticket berhasil dihapus.');
    }

    public function feedback(Request $request): View
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermissionOrRole($ticketUser, User::PERMISSION_REPORT_VIEW, [
            User::ROLE_CLIENT, User::ROLE_SUPER_CLIENT,
        ]);

        $dari = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());

        $baseQuery = DB::table('tickets as t')
            ->join('projects as p', 'p.id', '=', 't.project_id')
            ->join('clients as c', 'c.id', '=', 'p.client_id')
            ->whereBetween(DB::raw('DATE(t.updated_at)'), [$dari, $sampai]);

        $this->applyTicketDataScope($baseQuery, $ticketUser, [
            'creator' => 't.created_by',
            'client' => 'c.id',
            'assigned' => ['t.assigned_user_id'],
        ]);

        if ($ticketUser->canFilterAllClients() && $request->filled('client')) {
            $baseQuery->where('c.id', $request->integer('client'));
        }

        $query = (clone $baseQuery)->where('t.rate', '>', 0);

        $perClient = (clone $query)
            ->selectRaw('c.id as client_id, c.name as client_name,
                COUNT(*) as total_rated,
                ROUND(AVG(t.rate), 2) as avg_rating,
                SUM(CASE WHEN t.rate >= 4 THEN 1 ELSE 0 END) as rating_baik,
                SUM(CASE WHEN t.rate = 3 THEN 1 ELSE 0 END) as rating_cukup,
                SUM(CASE WHEN t.rate <= 2 THEN 1 ELSE 0 END) as rating_buruk')
            ->groupBy('c.id', 'c.name')
            ->orderByRaw('avg_rating ASC')
            ->get();

        $totalRated   = (clone $query)->count();
        $totalTickets = (clone $baseQuery)->count();
        $avgOverall   = (clone $query)->avg('t.rate');

        return view('tickets.feedback', [
            'ticketUser' => $ticketUser,
            'perClient' => $perClient,
            'totalRated' => $totalRated,
            'totalTickets' => $totalTickets,
            'avgOverall' => $avgOverall ? round($avgOverall, 2) : null,
            'clients' => Client::orderBy('name')->get(),
            'dari' => $dari,
            'sampai' => $sampai,
            'filters' => $request->only(['client']),
        ]);
    }

    public function report(Request $request): View
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermissionOrRole($ticketUser, User::PERMISSION_REPORT_VIEW, [
            User::ROLE_CLIENT, User::ROLE_SUPER_CLIENT,
        ]);

        $dari   = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());

        return view('tickets.report', [
            'ticketUser' => $ticketUser,
            'tickets'    => $this->buildReportQuery($request, $ticketUser, $dari, $sampai)->orderBy('a.created_at')->get(),
            'clients'    => Client::orderBy('name')->get(),
            'projects'   => Project::orderBy('name')->get(),
            'users'      => User::whereHas('roles', fn ($q) => $q->where('code', User::ROLE_ENGINEER))->orderBy('name')->get(),
            'statuses'   => $this->ticketStatuses(),
            'dari'       => $dari,
            'sampai'     => $sampai,
            'filters'    => $request->only(['client', 'project', 'user_handle_1', 'status']),
        ]);
    }

    public function exportReport(Request $request): mixed
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermissionOrRole($ticketUser, User::PERMISSION_REPORT_VIEW, [
            User::ROLE_CLIENT, User::ROLE_SUPER_CLIENT,
        ]);

        $dari   = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());
        $format = $request->query('format', 'excel');

        $tickets  = $this->buildReportQuery($request, $ticketUser, $dari, $sampai)->orderBy('a.created_at')->get();
        $statuses = $this->ticketStatuses();
        $filename = 'laporan-tiket_'.$dari.'_'.$sampai;

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('tickets.report_pdf', compact('tickets', 'statuses', 'dari', 'sampai'))
                ->setPaper('a4', 'landscape');
            return $pdf->download($filename.'.pdf');
        }

        return Excel::download(
            new TicketReportExport($tickets, $statuses, $dari, $sampai),
            $filename.'.xlsx'
        );
    }

    public function exportFeedback(Request $request): mixed
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermissionOrRole($ticketUser, User::PERMISSION_REPORT_VIEW, [
            User::ROLE_CLIENT, User::ROLE_SUPER_CLIENT,
        ]);

        $dari   = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());
        $format = $request->query('format', 'excel');

        $baseQuery = DB::table('tickets as t')
            ->join('projects as p', 'p.id', '=', 't.project_id')
            ->join('clients as c', 'c.id', '=', 'p.client_id')
            ->whereBetween(DB::raw('DATE(t.updated_at)'), [$dari, $sampai]);

        $this->applyTicketDataScope($baseQuery, $ticketUser, [
            'creator' => 't.created_by',
            'client' => 'c.id',
            'assigned' => ['t.assigned_user_id'],
        ]);

        if ($ticketUser->canFilterAllClients() && $request->filled('client')) {
            $baseQuery->where('c.id', $request->integer('client'));
        }

        $query = (clone $baseQuery)->where('t.rate', '>', 0);

        $perClient = (clone $query)
            ->selectRaw('c.id as client_id, c.name as client_name,
                COUNT(*) as total_rated,
                ROUND(AVG(t.rate), 2) as avg_rating,
                SUM(CASE WHEN t.rate >= 4 THEN 1 ELSE 0 END) as rating_baik,
                SUM(CASE WHEN t.rate = 3 THEN 1 ELSE 0 END) as rating_cukup,
                SUM(CASE WHEN t.rate <= 2 THEN 1 ELSE 0 END) as rating_buruk')
            ->groupBy('c.id', 'c.name')
            ->orderByRaw('avg_rating ASC')
            ->get();

        $totalRated   = (clone $query)->count();
        $totalTickets = (clone $baseQuery)->count();
        $avgOverall   = (clone $query)->avg('t.rate');
        $avgOverall   = $avgOverall ? round($avgOverall, 2) : null;
        $filename     = 'kepuasan-pelanggan_'.$dari.'_'.$sampai;

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('tickets.feedback_pdf', compact('perClient', 'totalRated', 'totalTickets', 'avgOverall', 'dari', 'sampai'))
                ->setPaper('a4', 'landscape');
            return $pdf->download($filename.'.pdf');
        }

        return Excel::download(
            new FeedbackReportExport($perClient, $dari, $sampai),
            $filename.'.xlsx'
        );
    }

    private function buildReportQuery(Request $request, $ticketUser, string $dari, string $sampai)
    {
        $query = DB::table('tickets as a')
            ->leftJoin('projects as b', 'b.id', '=', 'a.project_id')
            ->leftJoin('modules as c', 'c.id', '=', 'a.module_id')
            ->leftJoin('issue_types as d', 'd.id', '=', 'a.issue_type_id')
            ->leftJoin('users as e', 'e.id', '=', 'a.assigned_user_id')
            ->leftJoin('clients as f', 'f.id', '=', 'b.client_id')
            ->leftJoin('users as g', 'g.id', '=', 'a.created_by')
            ->leftJoin('flows as fl', 'fl.id', '=', 'a.flow_id')
            ->select(
                'a.*',
                'a.code as ticketid',
                'a.subject as subjek',
                'fl.action_key as flow_action_key',
                'b.client_id',
                'b.name as project_name',
                'c.name as modul_name',
                'd.description as keterangan_tiket',
                'e.name as nama',
                'f.name as client_name',
                'g.name as usercreated'
            )
            ->whereBetween(DB::raw('DATE(a.created_at)'), [$dari, $sampai]);

        $this->applyTicketDataScope($query, $ticketUser, [
            'creator'  => 'a.created_by',
            'client'   => 'b.client_id',
            'assigned' => ['a.assigned_user_id', 'a.secondary_assigned_user_id'],
        ]);

        if ($ticketUser->canFilterAllClients() && $request->filled('client')) {
            $query->where('b.client_id', $request->integer('client'));
        }
        if ($request->filled('project')) {
            $query->where('b.code', $request->string('project'));
        }
        if ($request->filled('user_handle_1')) {
            $query->where('a.assigned_user_id', $request->integer('user_handle_1'));
        }
        if ($request->filled('status')) {
            $state      = $request->string('status')->toString();
            $actionKeys = $this->stateToActionKeys($state);
            if ($state === 'open') {
                $query->whereNull('a.flow_id');
            } elseif ($actionKeys) {
                $query->whereIn('a.flow_id', Flow::whereIn('action_key', $actionKeys)->pluck('id'));
            }
        }

        return $query;
    }

    private function stateToActionKeys(string $state): array
    {
        return match ($state) {
            'on_handle' => ['assign_ticket', 'claim_ticket'],
            'done_it'   => ['mark_done'],
            'rehandle'  => ['request_rehandle'],
            'closed'    => ['close_ticket', 'rate_ticket'],
            default     => [],
        };
    }

    public function invoice(Request $request): View
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermission($ticketUser, User::PERMISSION_INVOICE_VIEW);

        $dari = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());
        $selectedClientId = $this->selectedInvoiceClientId($request, $ticketUser);
        $projectOptions = $this->invoiceProjectOptions($ticketUser, $selectedClientId);
        $mandays = $this->invoiceQuery($request, $ticketUser, $dari, $sampai)
            ->orderByDesc('total')
            ->get();
        $invoices = $this->storedInvoiceQuery($request, $ticketUser, $dari, $sampai)
            ->with(['client', 'project'])
            ->orderByDesc('created_at')
            ->get();
        $invoicedOverusedByMandays = Invoice::query()
            ->when($ticketUser->clientid, fn ($query) => $query->where('client_id', $ticketUser->clientid))
            ->when($ticketUser->canFilterAllClients() && $request->filled('client'), fn ($query) => $query->where('client_id', $request->integer('client')))
            ->when($request->filled('project'), function ($query) use ($request) {
                $projectId = Project::where('code', $request->string('project')->toString())->value('id');
                $query->where('project_id', $projectId);
            })
            ->selectRaw('mandays_id, COALESCE(SUM(overused_days), 0) as invoiced_overused_days')
            ->groupBy('mandays_id')
            ->pluck('invoiced_overused_days', 'mandays_id')
            ->all();

        return view('tickets.invoice', [
            'ticketUser' => $ticketUser,
            'mandays'    => $mandays,
            'invoices'   => $invoices,
            'clients'    => Client::orderBy('name')->get(),
            'projects'   => $projectOptions,
            'dari'       => $dari,
            'sampai'     => $sampai,
            'filters'    => $request->only(['client', 'project']),
            'invoicedOverusedByMandays' => $invoicedOverusedByMandays,
        ]);
    }

    public function storeInvoice(Request $request, int $mandaysId): RedirectResponse
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermission($ticketUser, User::PERMISSION_INVOICE_VIEW);

        $snapshot = $this->invoiceQuery(
            $request,
            $ticketUser,
            $request->query('dari', now()->startOfMonth()->toDateString()),
            $request->query('sampai', now()->toDateString())
        )->where('m.id', $mandaysId)->first();

        abort_if(! $snapshot, 404);

        if ((float) $snapshot->total <= 0) {
            return redirect()->route('tickets.invoice', $request->only(['dari', 'sampai', 'client', 'project']))
                ->with('ticket_error', 'Data ini belum memiliki nilai invoice.');
        }

        $alreadyInvoicedOverused = (int) Invoice::where('mandays_id', $snapshot->id)->sum('overused_days');
        $remainingOverused = max(0, (int) $snapshot->overused_days - $alreadyInvoicedOverused);
        $remainingFreeDays = max(0, (int) $snapshot->free_days - (int) $snapshot->used_days);

        if ($remainingOverused <= 0) {
            return redirect()->route('tickets.invoice', $request->only(['dari', 'sampai', 'client', 'project']))
                ->with('ticket_success', 'Tidak ada sisa overused yang perlu di-invoice lagi.');
        }

        $invoice = Invoice::create([
            'code' => $this->generateInvoiceCode(),
            'mandays_id' => $snapshot->id,
            'client_id' => $snapshot->client_id,
            'project_id' => $snapshot->project_id,
            'period_start' => $request->query('dari', $snapshot->maintenance_start_date),
            'period_end' => $request->query('sampai', $snapshot->maintenance_expiry_date),
            'free_days' => $remainingFreeDays,
            'used_days' => $snapshot->used_days,
            'overused_days' => $remainingOverused,
            'cost_per_day' => $snapshot->cost_per_day,
            'total' => $remainingOverused * (int) $snapshot->cost_per_day,
            'status' => Invoice::STATUS_UNPAID,
            'created_by' => $ticketUser->id,
        ]);

        return redirect()->route('tickets.invoice', $request->only(['dari', 'sampai', 'client', 'project']))
            ->with('ticket_success', 'Invoice '.$invoice->code.' berhasil dibuat.');
    }

    public function invoicePdf(Request $request, int $invoiceId): Response
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermission($ticketUser, User::PERMISSION_INVOICE_VIEW);

        $invoice = $this->storedInvoiceQuery(
            $request,
            $ticketUser,
            $request->query('dari', now()->startOfMonth()->toDateString()),
            $request->query('sampai', now()->toDateString())
        )->with(['client', 'project'])->findOrFail($invoiceId);

        $filename = 'invoice-'.$invoice->code.'.pdf';

        return Pdf::loadView('tickets.invoice_pdf', [
            'invoice' => $invoice,
            'printedAt' => now(),
        ])->setPaper('a4', 'portrait')->stream($filename);
    }

    public function markInvoicePaid(Request $request, int $invoiceId): RedirectResponse
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermission($ticketUser, User::PERMISSION_INVOICE_VIEW);

        $invoice = $this->storedInvoiceQuery(
            $request,
            $ticketUser,
            $request->query('dari', now()->startOfMonth()->toDateString()),
            $request->query('sampai', now()->toDateString())
        )->findOrFail($invoiceId);

        if ($invoice->isPaid()) {
            return redirect()->route('tickets.invoice', $request->only(['dari', 'sampai', 'client', 'project']))
                ->with('ticket_success', 'Invoice ini sudah ditandai paid sebelumnya.');
        }

        $invoice->status = Invoice::STATUS_PAID;
        $invoice->paid_at = now();
        $invoice->paid_by_user_id = $ticketUser->id;
        $invoice->save();

        return redirect()->route('tickets.invoice', $request->only(['dari', 'sampai', 'client', 'project']))
            ->with('ticket_success', 'Invoice berhasil ditandai paid.');
    }

    public function slaReport(Request $request): View
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermission($ticketUser, User::PERMISSION_SLA_VIEW);

        $dari   = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());

        $query = DB::table('tickets as a')
            ->join('projects as b', 'b.id', '=', 'a.project_id')
            ->join('clients as c', 'c.id', '=', 'b.client_id')
            ->leftJoin('users as e', 'e.id', '=', 'a.assigned_user_id')
            ->leftJoin('flows as fl', 'fl.id', '=', 'a.flow_id')
            ->leftJoin('issue_types as it', 'it.id', '=', 'a.issue_type_id')
            ->whereNotNull('it.sla_days')
            ->where(function ($q) {
                // closed late
                $q->whereRaw('a.approved_by_user_id IS NOT NULL AND DATEDIFF(a.closed_at, DATE_ADD(a.created_at, INTERVAL it.sla_days DAY)) > 0')
                  // still open and past SLA
                  ->orWhereRaw('a.approved_by_user_id IS NULL AND DATEDIFF(CURDATE(), DATE_ADD(a.created_at, INTERVAL it.sla_days DAY)) > 0');
            })
            ->whereBetween(DB::raw('DATE(a.created_at)'), [$dari, $sampai])
            ->select(
                'a.*',
                'a.code as ticketid',
                'a.subject as subjek',
                'b.name as project_name',
                'c.name as client_name',
                'e.name as handler_name',
                'fl.action_key as flow_action_key',
                'it.name as type_name',
                'it.sla_days as sla_days',
                DB::raw('DATE_ADD(a.created_at, INTERVAL it.sla_days DAY) as sla_deadline'),
                DB::raw('DATEDIFF(COALESCE(a.closed_at, CURDATE()), DATE_ADD(a.created_at, INTERVAL it.sla_days DAY)) as days_late')
             )
            ->orderByDesc('days_late');

        $this->applyTicketDataScope($query, $ticketUser, [
            'creator' => 'a.created_by',
            'client' => 'b.client_id',
            'assigned' => ['a.assigned_user_id', 'a.secondary_assigned_user_id'],
        ]);

        if ($ticketUser->canFilterAllClients() && $request->filled('client')) {
            $query->where('b.client_id', $request->integer('client'));
        }
        if ($request->filled('project')) {
            $query->where('b.code', $request->string('project')->toString());
        }
        if ($request->filled('status')) {
            $state = $request->string('status')->toString();
            $actionKeys = $this->stateToActionKeys($state);

            if ($state === 'open') {
                $query->whereNull('a.flow_id');
            } elseif ($actionKeys) {
                $flowIds = Flow::whereIn('action_key', $actionKeys)->pluck('id');
                $query->whereIn('a.flow_id', $flowIds);
            }
        }

        $selectedClientId = $ticketUser->canFilterAllClients()
            ? ($request->filled('client') ? $request->integer('client') : null)
            : $ticketUser->clientid;
        $projectOptions = Project::query()
            ->when($ticketUser->clientid, fn ($builder) => $builder->where('client_id', $ticketUser->clientid))
            ->when($selectedClientId, fn ($builder) => $builder->where('client_id', $selectedClientId))
            ->orderBy('name')
            ->get();

        $breached = $query->get();

        return view('tickets.sla', [
            'ticketUser' => $ticketUser,
            'breached'   => $breached,
            'clients'    => Client::orderBy('name')->get(),
            'projects'   => $projectOptions,
            'statuses'   => $this->ticketStatuses(),
            'dari'       => $dari,
            'sampai'     => $sampai,
            'filters'    => $request->only(['client', 'project', 'status']),
        ]);
    }

    protected function ticketQuery(Request $request, User $ticketUser)
    {
        $query = Ticket::query()
            ->leftJoin('projects as projects', 'projects.id', '=', 'tickets.project_id')
            ->leftJoin('modules as modules', 'modules.id', '=', 'tickets.module_id')
            ->leftJoin('issue_types as types', 'types.id', '=', 'tickets.issue_type_id')
            ->leftJoin('users as handler_user', 'handler_user.id', '=', 'tickets.assigned_user_id')
            ->leftJoin('users as creator_user', 'creator_user.id', '=', 'tickets.created_by')
            ->leftJoin('clients as clients', 'clients.id', '=', 'projects.client_id')
            ->select(
                'tickets.*',
                'projects.name as project_name',
                'projects.client_id as clientid',
                'modules.name as modul_name',
                'types.description as keterangan_tiket',
                'handler_user.name as handler_name',
                'creator_user.name as creator_name',
                'clients.name as client_name'
            );

        $this->applyTicketDataScope($query, $ticketUser, [
            'creator' => 'tickets.created_by',
            'client' => 'projects.client_id',
            'assigned' => ['tickets.assigned_user_id', 'tickets.secondary_assigned_user_id'],
        ]);

        if ($ticketUser->canFilterAllClients() && $request->filled('client')) {
            $query->where('projects.client_id', $request->integer('client'));
        }
        if ($request->filled('project')) {
            $query->where('projects.code', $request->string('project'));
        }
        if ($request->filled('subjek')) {
            $query->where('tickets.subject', 'like', '%'.$request->string('subjek').'%');
        }
        if ($request->filled('modul')) {
            $query->where('modules.code', $request->string('modul'));
        }
        if ($request->filled('status')) {
            $state = $request->string('status')->toString();
            $actionKeys = $this->stateToActionKeys($state);
            if ($state === 'open') {
                $query->whereNull('tickets.flow_id');
            } elseif ($actionKeys) {
                $flowIds = \App\Models\Flow::whereIn('action_key', $actionKeys)->pluck('id');
                $query->whereIn('tickets.flow_id', $flowIds);
            }
        }

        return $query->orderByDesc('tickets.updated_at');
    }

    protected function findAuthorizedTicket(string $ticketId, User $ticketUser): Ticket
    {
        $ticket = Ticket::resolveRouteBindingValue($ticketId);
        abort_if(! $ticket, 404);

        $query = Ticket::query()->whereKey($ticket->id);

        switch ($ticketUser->dataScope()) {
            case User::SCOPE_SELF:
                $query->where('created_by', $ticketUser->id);
                break;

            case User::SCOPE_CLIENT:
                $query->whereHas('project', fn ($builder) => $builder->where('client_id', $ticketUser->clientid));
                break;

            case User::SCOPE_ASSIGNED:
                $query->where(function ($builder) use ($ticketUser) {
                    $builder->where('assigned_user_id', $ticketUser->id)
                        ->orWhere('secondary_assigned_user_id', $ticketUser->id);
                });
                break;
        }

        return $query->firstOrFail();
    }

    protected function applyTicketDataScope($query, User $ticketUser, array $columns): void
    {
        app(DataScopeService::class)->applyTicketScope($query, $ticketUser, $columns);
    }

    protected function selectedInvoiceClientId(Request $request, User $ticketUser): ?int
    {
        return $ticketUser->canFilterAllClients()
            ? ($request->filled('client') ? $request->integer('client') : null)
            : $ticketUser->clientid;
    }

    protected function invoiceProjectOptions(User $ticketUser, ?int $selectedClientId)
    {
        return Project::query()
            ->when($ticketUser->clientid, fn ($query) => $query->where('client_id', $ticketUser->clientid))
            ->when($selectedClientId, fn ($query) => $query->where('client_id', $selectedClientId))
            ->orderBy('name')
            ->get();
    }

    protected function invoiceQuery(Request $request, User $ticketUser, string $dari, string $sampai)
    {
        return DB::table('mandays as m')
            ->join('clients as c', 'c.id', '=', 'm.client_id')
            ->leftJoin('projects as p', 'p.id', '=', 'm.project_id')
            ->whereDate('m.maintenance_start_date', '<=', $sampai)
            ->whereDate('m.maintenance_expiry_date', '>=', $dari)
            ->whereNull('m.deleted_at')
            ->when($ticketUser->clientid, fn ($query) => $query->where('m.client_id', $ticketUser->clientid))
            ->when($ticketUser->canFilterAllClients() && $request->filled('client'), fn ($query) => $query->where('m.client_id', $request->integer('client')))
            ->when($request->filled('project'), fn ($query) => $query->where('p.code', $request->string('project')->toString()))
            ->selectRaw("
                m.id,
                m.client_id,
                m.project_id,
                c.name,
                p.name as project_name,
                m.free_days,
                m.cost_per_day,
                m.maintenance_start_date,
                m.maintenance_expiry_date,
                COALESCE((
                    SELECT SUM(t.mandays_count)
                    FROM tickets t
                    WHERE (
                        (m.project_id IS NOT NULL AND t.project_id = m.project_id)
                        OR
                        (m.project_id IS NULL AND t.project_id IN (
                            SELECT id FROM projects WHERE client_id = m.client_id
                        ))
                    )
                    AND DATE(t.created_at) BETWEEN m.maintenance_start_date AND m.maintenance_expiry_date
                ), 0) as used_days,
                GREATEST(0, m.free_days - COALESCE((
                    SELECT SUM(t.mandays_count)
                    FROM tickets t
                    WHERE (
                        (m.project_id IS NOT NULL AND t.project_id = m.project_id)
                        OR
                        (m.project_id IS NULL AND t.project_id IN (
                            SELECT id FROM projects WHERE client_id = m.client_id
                        ))
                    )
                    AND DATE(t.created_at) BETWEEN m.maintenance_start_date AND m.maintenance_expiry_date
                ), 0)) as remaining_free_days,
                GREATEST(0, COALESCE((
                    SELECT SUM(t.mandays_count)
                    FROM tickets t
                    WHERE (
                        (m.project_id IS NOT NULL AND t.project_id = m.project_id)
                        OR
                        (m.project_id IS NULL AND t.project_id IN (
                            SELECT id FROM projects WHERE client_id = m.client_id
                        ))
                    )
                    AND DATE(t.created_at) BETWEEN m.maintenance_start_date AND m.maintenance_expiry_date
                ), 0) - m.free_days) as overused_days,
                GREATEST(0, COALESCE((
                    SELECT SUM(t.mandays_count)
                    FROM tickets t
                    WHERE (
                        (m.project_id IS NOT NULL AND t.project_id = m.project_id)
                        OR
                        (m.project_id IS NULL AND t.project_id IN (
                            SELECT id FROM projects WHERE client_id = m.client_id
                        ))
                    )
                    AND DATE(t.created_at) BETWEEN m.maintenance_start_date AND m.maintenance_expiry_date
                ), 0) - m.free_days) * m.cost_per_day as total
            ");
    }

    protected function storedInvoiceQuery(Request $request, User $ticketUser, string $dari, string $sampai)
    {
        return Invoice::query()
            ->when($ticketUser->clientid, fn ($query) => $query->where('client_id', $ticketUser->clientid))
            ->when($ticketUser->canFilterAllClients() && $request->filled('client'), fn ($query) => $query->where('client_id', $request->integer('client')))
            ->when($request->filled('project'), function ($query) use ($request) {
                $projectId = Project::where('code', $request->string('project')->toString())->value('id');
                $query->where('project_id', $projectId);
            })
            ->whereDate('period_start', '<=', $sampai)
            ->whereDate('period_end', '>=', $dari);
    }

    protected function generateInvoiceCode(): string
    {
        do {
            $code = 'INV-'.now()->format('Ymd').'-'.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        } while (Invoice::where('code', $code)->exists());

        return $code;
    }

    protected function storeAttachments(Request $request, string $ticketCode, string $uploadedBy, ?int $historyId = null): void
    {
        if (! $request->hasFile('gambar')) {
            return;
        }

        $ticketId = Ticket::resolveRouteBindingValue($ticketCode)?->id;
        if (! $ticketId) {
            return;
        }

        foreach ((array) $request->file('gambar') as $file) {
            if (! $file || ! $file->isValid()) {
                continue;
            }

            $filename = (string) Str::uuid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('assets/uploads/ticket'), $filename);

            Image::create([
                'ticket_id' => $ticketId,
                'history_id' => $historyId,
                'uploaded_by_user_id' => $uploadedBy,
                'code' => (string) Str::uuid(),
                'path' => asset('assets/uploads/ticket/'.$filename),
                'created_by' => $uploadedBy,
                'updated_by' => $uploadedBy,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
