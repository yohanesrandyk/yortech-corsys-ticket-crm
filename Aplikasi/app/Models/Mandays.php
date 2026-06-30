<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mandays extends Model
{
    use SoftDeletes;

    protected $table = 'mandays';

    protected $guarded = [];

    protected $casts = [
        'maintenance_start_date'  => 'date',
        'maintenance_expiry_date' => 'date',
        'invoice_paid_at'         => 'datetime',
        'free_days'               => 'integer',
        'cost_per_day'            => 'integer',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function invoicePaidBy()
    {
        return $this->belongsTo(User::class, 'invoice_paid_by_user_id');
    }

    public function isExpired(): bool
    {
        return $this->maintenance_expiry_date->isPast();
    }

    public function isExpiringSoon(int $days = 30): bool
    {
        return ! $this->isExpired()
            && $this->maintenance_expiry_date->diffInDays(now()) <= $days;
    }
}
