<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    protected $table = 'histories';

    protected $guarded = [];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function userData()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function attachments()
    {
        return $this->hasMany(Image::class, 'history_id');
    }

    public function flow()
    {
        return $this->belongsTo(Flow::class, 'flow_id');
    }

    public function prevFlow()
    {
        return $this->belongsTo(Flow::class, 'prev_flow_id');
    }

    public function getKeteranganAttribute(): ?string
    {
        return $this->description;
    }

    public function setKeteranganAttribute(?string $value): void
    {
        $this->attributes['description'] = $value;
    }

    public function getUserAttribute(): ?int
    {
        return $this->user_id;
    }

    public function setUserAttribute(?int $value): void
    {
        $this->attributes['user_id'] = $value;
    }
}
