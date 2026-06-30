<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    protected $table = 'issue_types';

    protected $guarded = [];

    public static function resolveRouteBindingValue(string $value): ?self
    {
        return static::query()
            ->when(ctype_digit($value), fn ($query) => $query->where('id', (int) $value))
            ->orWhere('code', $value)
            ->first();
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'issue_type_id');
    }

    public function getJnsTicketAttribute(): ?string
    {
        return $this->code ?? $this->attributes['jns_ticket'] ?? null;
    }

    public function setJnsTicketAttribute(?string $value): void
    {
        $this->attributes['code'] = $value;
    }

    public function getKeteranganAttribute(): ?string
    {
        return $this->description ?: $this->name;
    }

    public function setKeteranganAttribute(?string $value): void
    {
        $this->attributes['description'] = $value;
    }

    public function getOtorisasiAttribute(): string
    {
        return $this->requires_authorization ? 'Y' : 'N';
    }

    public function setOtorisasiAttribute(string $value): void
    {
        $this->attributes['requires_authorization'] = $value === 'Y';
    }
}
