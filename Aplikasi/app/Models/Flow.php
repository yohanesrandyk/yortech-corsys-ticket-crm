<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flow extends Model
{
    public const SIDE_ALL      = 'all';
    public const SIDE_CLIENT   = 'client';
    public const SIDE_INTERNAL = 'internal';

    protected $table = 'flows';

    protected $guarded = [];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active'  => 'boolean',
    ];

    public static function actionOptions(): array
    {
        return [
            'assign_ticket'  => 'Assign ticket open',
            'claim_ticket'   => 'Claim ticket open',
            'mark_done'      => 'Tandai selesai (Done IT)',
            'request_rehandle' => 'Minta re-handle ticket',
            'close_ticket'   => 'Tutup ticket',
            'rate_ticket'    => 'Kirim rating',
            'update_mandays' => 'Update mandays',
        ];
    }

    public function actionLabel(): string
    {
        return self::actionOptions()[$this->action_key] ?? $this->action_key;
    }

    public static function stateFrom(?string $actionKey): string
    {
        return match ($actionKey) {
            'assign_ticket', 'claim_ticket' => 'on_handle',
            'mark_done'                     => 'done_it',
            'request_rehandle'             => 'rehandle',
            'close_ticket', 'rate_ticket'   => 'closed',
            default                         => 'open',
        };
    }

    public static function labelForState(string $state): string
    {
        return match ($state) {
            'on_handle' => 'On Handle',
            'done_it'   => 'Done IT',
            'rehandle'  => 'Re-handle',
            'closed'    => 'Closed',
            default     => 'Open',
        };
    }

    public static function badgeForState(string $state): string
    {
        return match ($state) {
            'on_handle' => 'info',
            'done_it'   => 'primary',
            'rehandle'  => 'danger',
            'closed'    => 'success',
            default     => 'dark',
        };
    }

    public static function menuBadgeForState(string $state): string
    {
        return match ($state) {
            'on_handle' => 'info',
            'done_it'   => 'primary',
            'rehandle'  => 'danger',
            'closed'    => 'success',
            default     => 'warning',
        };
    }

    public function currentState(): string
    {
        return self::stateFrom($this->action_key);
    }

    public function stateLabel(): string
    {
        return self::labelForState($this->currentState());
    }

    public function stateBadgeClass(): string
    {
        return self::badgeForState($this->currentState());
    }

}
