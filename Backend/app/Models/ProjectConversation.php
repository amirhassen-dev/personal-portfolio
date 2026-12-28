<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectConversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'message_id',
        'sender_type',
        'sender_name',
        'sender_email',
        'message',
        'is_read_by_admin',
        'is_read_by_client',
    ];

    protected $casts = [
        'is_read_by_admin' => 'boolean',
        'is_read_by_client' => 'boolean',
    ];

    public function projectRequest(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'message_id');
    }
}
