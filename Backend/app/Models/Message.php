<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'sender_name',
        'sender_email',
        'project_type',
        'budget_range',
        'message',
        'status',
        'client_token',
        'last_client_activity_at',
        'is_read',
        'ip_address',
    ];

    protected $hidden = [
        'client_token',
        'ip_address',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'last_client_activity_at' => 'datetime',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(ProjectConversation::class, 'message_id')->orderBy('created_at', 'asc');
    }
}
