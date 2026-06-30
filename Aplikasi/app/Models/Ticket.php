<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $table = 'tickets';

    protected $guarded = [];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function resolveRouteBindingValue(string $value): ?self
    {
        return static::query()
            ->when(ctype_digit($value), fn ($query) => $query->where('id', (int) $value))
            ->orWhere('code', $value)
            ->first();
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function module()
    {
        return $this->belongsTo(Module::class, 'module_id');
    }

    public function type()
    {
        return $this->belongsTo(Type::class, 'issue_type_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function checker()
    {
        return $this->belongsTo(User::class, 'secondary_assigned_user_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    public function currentFlow()
    {
        return $this->belongsTo(Flow::class, 'flow_id');
    }

    public function currentState(): string
    {
        return Flow::stateFrom($this->currentFlow?->action_key);
    }

    public function stateLabel(): string
    {
        return Flow::labelForState($this->currentState());
    }

    public function stateBadgeClass(): string
    {
        return Flow::badgeForState($this->currentState());
    }

    public function attachments()
    {
        return $this->hasMany(Image::class, 'ticket_id');
    }

    public function histories()
    {
        return $this->hasMany(History::class, 'ticket_id')->latest('created_at');
    }

    public function getTicketidAttribute(): ?string
    {
        return $this->code;
    }

    public function setTicketidAttribute(?string $value): void
    {
        $this->attributes['code'] = $value;
    }

    public function getProjectidAttribute(): ?string
    {
        return isset($this->attributes['project_id']) ? (string) $this->attributes['project_id'] : null;
    }

    public function getModulidAttribute(): ?string
    {
        return isset($this->attributes['module_id']) ? (string) $this->attributes['module_id'] : null;
    }

    public function getJnsTicketAttribute(): ?string
    {
        return $this->type?->code;
    }

    public function getSubjekAttribute(): ?string
    {
        return $this->subject;
    }

    public function setSubjekAttribute(?string $value): void
    {
        $this->attributes['subject'] = $value;
    }

    public function getKeteranganAttribute(): ?string
    {
        return $this->description;
    }

    public function setKeteranganAttribute(?string $value): void
    {
        $this->attributes['description'] = $value;
    }

    public function getDatelineAttribute(): ?string
    {
        return $this->internal_deadline;
    }

    public function setDatelineAttribute(?string $value): void
    {
        $this->attributes['internal_deadline'] = $value;
    }

    public function getUserCreateAttribute(): ?int
    {
        return $this->created_by;
    }

    public function setUserCreateAttribute(?int $value): void
    {
        $this->attributes['created_by'] = $value;
    }

    public function getUserHandleAttribute(): ?int
    {
        return $this->assigned_user_id;
    }

    public function setUserHandleAttribute(?int $value): void
    {
        $this->attributes['assigned_user_id'] = $value;
    }

    public function getUserHandle1Attribute(): ?int
    {
        return $this->secondary_assigned_user_id;
    }

    public function setUserHandle1Attribute(?int $value): void
    {
        $this->attributes['secondary_assigned_user_id'] = $value;
    }

    public function getDateClosedAttribute(): ?string
    {
        return $this->closed_at;
    }

    public function setDateClosedAttribute(?string $value): void
    {
        $this->attributes['closed_at'] = $value;
    }

    public function getFlagTicketAttribute(): ?int
    {
        return match ($this->currentFlow?->action_key) {
            'assign_ticket', 'claim_ticket' => 2,
            'mark_done'                     => 4,
            'request_rehandle'             => 7,
            'close_ticket', 'rate_ticket'   => 5,
            default                         => 0,
        };
    }

    public function setFlagTicketAttribute(?int $value): void
    {
        $actionKey = match ($value) {
            2 => 'assign_ticket',
            4 => 'mark_done',
            7 => 'request_rehandle',
            5 => 'close_ticket',
            default => null,
        };

        if ($actionKey) {
            $flow = Flow::where('action_key', $actionKey)->orderBy('sort_order')->first();
            $this->attributes['flow_id'] = $flow?->id;
        } else {
            $this->attributes['flow_id'] = null;
        }
    }

    public function getHariMandaysAttribute(): ?int
    {
        return $this->mandays_count;
    }

    public function setHariMandaysAttribute(?int $value): void
    {
        $this->attributes['mandays_count'] = $value;
    }

    public function getUserApproveAttribute(): ?string
    {
        if ($this->approved_by_user_id) {
            return 'Y';
        }

        return null;
    }

    public function setUserApproveAttribute(?string $value): void
    {
        $this->attributes['approved_by_user_id'] = $value === 'Y' ? ($this->attributes['approved_by_user_id'] ?? null) : null;
    }

}
