<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $table = 'attachments';

    protected $guarded = [];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function history()
    {
        return $this->belongsTo(History::class, 'history_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id', 'id');
    }

    public function getTicketidAttribute(): ?string
    {
        return $this->ticket?->code;
    }

    public function getUploadedByAttribute(): ?int
    {
        return $this->uploaded_by_user_id;
    }

    public function setUploadedByAttribute(?int $value): void
    {
        $this->attributes['uploaded_by_user_id'] = $value;
    }

    public function getImageidAttribute(): ?string
    {
        return $this->code;
    }

    public function setImageidAttribute(?string $value): void
    {
        $this->attributes['code'] = $value;
    }
}
