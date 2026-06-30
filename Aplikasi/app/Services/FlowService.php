<?php

namespace App\Services;

use App\Models\Flow;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class FlowService
{
    /**
     * Defines which action_keys can follow each state.
     * State is derived from the current flow's action_key via Flow::stateFrom().
     */
    private const TRANSITIONS = [
        'open'      => ['assign_ticket', 'claim_ticket'],
        'on_handle' => ['mark_done', 'update_mandays'],
        'done_it'   => ['close_ticket', 'request_rehandle'],
        'rehandle'  => ['mark_done', 'update_mandays'],
        'closed'    => ['rate_ticket'],
    ];

    public function getAvailableFlows(User $user, Ticket $ticket): Collection
    {
        $state = Flow::stateFrom($ticket->currentFlow?->action_key);
        $allowedActions = self::TRANSITIONS[$state] ?? [];

        return Flow::query()
            ->where('is_active', true)
            ->whereIn('action_key', $allowedActions)
            ->orderBy('sort_order')
            ->get()
            ->filter(fn (Flow $flow) => $this->isVisibleForUser($flow, $user))
            ->filter(fn (Flow $flow) => $this->passesSpecialConditions($flow, $ticket))
            ->values();
    }

    public function resolveAuthorizedFlow(User $user, Ticket $ticket, ?string $flowCode): ?Flow
    {
        if (! $flowCode) {
            return null;
        }

        $flow = Flow::query()
            ->where('code', $flowCode)
            ->where('is_active', true)
            ->first();

        if (! $flow) {
            throw ValidationException::withMessages(['flow_code' => 'Flow ticket tidak ditemukan.']);
        }

        $state = Flow::stateFrom($ticket->currentFlow?->action_key);
        $allowedActions = self::TRANSITIONS[$state] ?? [];

        if (! in_array($flow->action_key, $allowedActions, true)
            || ! $this->isVisibleForUser($flow, $user)
            || ! $this->passesSpecialConditions($flow, $ticket)) {
            throw ValidationException::withMessages(['flow_code' => 'Flow ticket tidak valid untuk kondisi ticket saat ini.']);
        }

        return $flow;
    }

    public function applyFlow(Flow $flow, Ticket $ticket, User $user, array $payload): array
    {
        $previousFlowId = $ticket->flow_id;
        $historyNote = $payload['keterangan'] ?? null;
        $notifyKey = null;
        $isManager = $user->hasAnyRole([User::ROLE_MANAGER, User::ROLE_ADMIN]);

        switch ($flow->action_key) {
            case 'assign_ticket':
            case 'claim_ticket':
            case 'assign_rehandle':
            case 'claim_rehandle':
                $assignedId = ($isManager && filled($payload['assigned_user_id'] ?? null))
                    ? (int) $payload['assigned_user_id']
                    : $user->id;
                $ticket->flow_id   = $flow->id;
                $ticket->user_handle = $assignedId;
                $assignedUser = User::find($assignedId);
                $historyNote = $historyNote ?: match ($flow->action_key) {
                    'claim_rehandle' => 'Ticket re-handle diambil oleh '.$user->nama.'.',
                    'assign_rehandle' => 'Ticket re-handle ditugaskan ke '.($assignedUser?->nama ?? '-').' oleh '.$user->nama.'.',
                    default => ($assignedId === $user->id
                        ? 'Ticket diambil oleh '.$user->nama.'.'
                        : 'Ticket ditugaskan ke '.($assignedUser?->nama ?? '-').' oleh '.$user->nama.'.'),
                };
                $notifyKey = 'assigned';
                break;

            case 'mark_done':
                $ticket->flow_id      = $flow->id;
                $ticket->user_handle_1 = $user->id;
                $historyNote = $historyNote ?: 'Ticket ditandai selesai oleh '.$user->nama.'.';
                $notifyKey = 'done';
                break;

            case 'close_ticket':
                $ticket->flow_id            = $flow->id;
                $ticket->approved_by_user_id = $user->id;
                $ticket->date_closed        = now()->toDateString();
                if (! empty($payload['rating'])) {
                    $ticket->rate = (int) $payload['rating'];
                    $historyNote  = $historyNote ?: 'Ticket ditutup dan diberi rating '.$payload['rating'].'/5 oleh '.$user->nama.'.';
                } else {
                    $historyNote = $historyNote ?: 'Ticket ditutup oleh '.$user->nama.'.';
                }
                $notifyKey = 'closed';
                break;

            case 'request_rehandle':
                $ticket->flow_id = $flow->id;
                $ticket->approved_by_user_id = null;
                $ticket->date_closed = null;
                $ticket->user_handle_1 = null;
                $historyNote = $historyNote ?: 'Client '.$user->nama.' meminta ticket untuk di-handle ulang.';
                break;

            case 'rate_ticket':
                $ticket->rate = (int) $payload['rating'];
                $historyNote  = $historyNote ?: 'Client '.$user->nama.' memberikan rating '.$payload['rating'].'/5.';
                break;

            case 'update_mandays':
                $ticket->hari_mandays = (int) $payload['mandays'];
                $ticket->dateline     = $ticket->created_at->addDays((int) $payload['mandays'])->toDateString();
                $historyNote = $historyNote ?: 'Manday diubah menjadi '.$payload['mandays'].' hari.';
                break;

            default:
                throw ValidationException::withMessages(['flow_code' => 'Action flow belum didukung.']);
        }

        return [
            'history_note'    => $historyNote ?: 'Ticket diperbarui.',
            'previous_flow_id' => $previousFlowId,
            'current_flow_id'  => $ticket->flow_id,
            'notify_key'      => $notifyKey,
        ];
    }

    protected function isVisibleForUser(Flow $flow, User $user): bool
    {
        if (! in_array($flow->workspace_side, [$user->workspaceSide(), Flow::SIDE_ALL], true)) {
            return false;
        }

        $role = $user->primaryRoleCode();
        $allowedRoles = match ($flow->action_key) {
            'assign_ticket', 'assign_rehandle'  => [User::ROLE_ADMIN, User::ROLE_MANAGER],
            'claim_ticket', 'claim_rehandle'    => [User::ROLE_ADMIN, User::ROLE_ENGINEER],
            'mark_done'      => [User::ROLE_ADMIN, User::ROLE_MANAGER, User::ROLE_ENGINEER],
            'close_ticket', 'request_rehandle', 'rate_ticket' => [User::ROLE_CLIENT, User::ROLE_SUPER_CLIENT],
            'update_mandays' => [User::ROLE_ADMIN, User::ROLE_MANAGER, User::ROLE_ENGINEER],
            default          => [],
        };

        if ($allowedRoles && ! in_array($role, $allowedRoles, true)) {
            return false;
        }

        return true;
    }

    protected function passesSpecialConditions(Flow $flow, Ticket $ticket): bool
    {
        if ($flow->action_key === 'rate_ticket') {
            return (int) ($ticket->rate ?? 0) === 0;
        }

        return true;
    }
}
