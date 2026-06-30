<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $table = 'modules';

    protected $guarded = [];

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

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'module_id');
    }

    public function getModulidAttribute(): ?string
    {
        return $this->code;
    }

    public function setModulidAttribute(?string $value): void
    {
        $this->attributes['code'] = $value;
    }

    public function getModulNameAttribute(): ?string
    {
        return $this->name;
    }

    public function setModulNameAttribute(?string $value): void
    {
        $this->attributes['name'] = $value;
    }

    public function getProjectidAttribute(): ?string
    {
        return isset($this->attributes['project_id']) ? (string) $this->attributes['project_id'] : null;
    }
}
