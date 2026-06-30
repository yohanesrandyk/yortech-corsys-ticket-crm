<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table = 'clients';

    protected $guarded = [];

    public function users()
    {
        return $this->hasMany(User::class, 'client_id');
    }

    public function projects()
    {
        return $this->hasMany(Project::class, 'client_id');
    }

    public function tickets()
    {
        return $this->hasManyThrough(Ticket::class, Project::class, 'client_id', 'project_id');
    }

    public function getPhnAttribute(): ?string
    {
        return $this->phone;
    }

    public function setPhnAttribute(?string $value): void
    {
        $this->attributes['phone'] = $value;
    }

    public function getGrupAttribute(): int
    {
        return (int) ($this->group_id ?? 0);
    }

    public function setGrupAttribute(?int $value): void
    {
        $this->attributes['group_id'] = $value ?? 0;
    }
}
