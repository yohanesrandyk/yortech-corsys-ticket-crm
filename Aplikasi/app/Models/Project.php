<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'projects';

    protected $guarded = [];

    public static function resolveRouteBindingValue(string $value): ?self
    {
        return static::query()
            ->when(ctype_digit($value), fn ($query) => $query->where('id', (int) $value))
            ->orWhere('code', $value)
            ->first();
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function modules()
    {
        return $this->hasMany(Module::class, 'project_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'project_id');
    }

    public function getProjectidAttribute(): ?string
    {
        return $this->code;
    }

    public function setProjectidAttribute(?string $value): void
    {
        $this->attributes['code'] = $value;
    }

    public function getProjectNameAttribute(): ?string
    {
        return $this->name;
    }

    public function setProjectNameAttribute(?string $value): void
    {
        $this->attributes['name'] = $value;
    }

    public function getClientidAttribute(): ?int
    {
        return isset($this->attributes['client_id']) ? (int) $this->attributes['client_id'] : null;
    }

    public function setClientidAttribute(?int $value): void
    {
        $this->attributes['client_id'] = $value;
    }
}
