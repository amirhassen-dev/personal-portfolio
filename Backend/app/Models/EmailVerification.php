<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'name',
        'otp_hash',
        'verification_token',
        'expires_at',
        'verified_at',
        'used_at',
        'attempts',
        'resend_count',
        'last_sent_at',
        'ip_address',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
        'used_at' => 'datetime',
        'last_sent_at' => 'datetime',
        'attempts' => 'integer',
        'resend_count' => 'integer',
    ];

    /**
     * Check if OTP has expired (5-minute TTL).
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * Check if this verification token has already been consumed.
     */
    public function isUsed(): bool
    {
        return !is_null($this->used_at);
    }
}
