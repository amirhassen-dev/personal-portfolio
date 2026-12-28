<?php

namespace App\Services;

use App\Mail\SendContactOtpMail;
use App\Models\EmailVerification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class OtpService
{
    public const OTP_TTL_MINUTES = 5;
    public const RESEND_COOLDOWN_SECONDS = 60;
    public const MAX_ATTEMPTS = 5;
    public const MAX_RESENDS = 5;

    /**
     * Generate & send a secure 6-digit OTP to the client's email.
     */
    public function sendOtp(string $name, string $email, ?string $ipAddress = null): array
    {
        $normalizedEmail = strtolower(trim($email));

        // 1. Check if a recent OTP was sent within the cooldown window (60s)
        $latest = EmailVerification::where('email', $normalizedEmail)
            ->whereNull('verified_at')
            ->latest()
            ->first();

        if ($latest && $latest->last_sent_at) {
            $secondsSinceLast = now()->diffInSeconds($latest->last_sent_at);
            if ($secondsSinceLast < self::RESEND_COOLDOWN_SECONDS) {
                $wait = self::RESEND_COOLDOWN_SECONDS - $secondsSinceLast;
                return [
                    'success' => false,
                    'message' => "እባክዎ እንደገና ከመጠየቅዎ በፊት {$wait} ሰከንዶች ይጠብቁ (Please wait {$wait}s before requesting a new OTP).",
                    'cooldown_remaining' => $wait,
                    'status_code' => 429,
                ];
            }
        }

        // 2. Check maximum resends within 15 minutes window (Spam protection)
        $resendsRecently = EmailVerification::where('email', $normalizedEmail)
            ->where('created_at', '>=', now()->subMinutes(15))
            ->count();

        if ($resendsRecently >= self::MAX_RESENDS) {
            return [
                'success' => false,
                'message' => "የማረጋገጫ ጥያቄዎች በዝተዋል፤ እባክዎ ከ15 ደቂቃ በኋላ እንደገና ይሞክሩ (Too many OTP requests. Please wait 15 minutes).",
                'status_code' => 429,
            ];
        }

        // 3. Generate cryptographically secure 6-digit OTP
        $otp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        // 4. Hash OTP with Bcrypt before saving to database (Zero plain-text exposure)
        $verification = EmailVerification::create([
            'name' => trim($name),
            'email' => $normalizedEmail,
            'otp_hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(self::OTP_TTL_MINUTES),
            'last_sent_at' => now(),
            'attempts' => 0,
            'resend_count' => $resendsRecently + 1,
            'ip_address' => $ipAddress,
        ]);

        // 5. Send synchronously via configured mailer
        try {
            Mail::to($normalizedEmail)->send(new SendContactOtpMail($name, $otp, self::OTP_TTL_MINUTES));
        } catch (\Throwable $e) {
            Log::error("Failed to deliver OTP email to {$normalizedEmail}: " . $e->getMessage(), [
                'exception' => $e,
            ]);

            // Invalidate record so failed attempt doesn't block client
            $verification->delete();

            return [
                'success' => false,
                'message' => 'የማረጋገጫ ኮዱን ወደ ኢሜይልዎ መላክ አልተቻለም፤ እባክዎ የኢሜይል ቅንብሩን (SMTP/API Key) ያረጋግጡ (Failed to deliver OTP email: ' . $e->getMessage() . ')',
                'status_code' => 500,
                'error' => $e->getMessage(),
            ];
        }

        // Log successful generation
        Log::info("Secure Contact OTP successfully sent to {$normalizedEmail}");

        return [
            'success' => true,
            'message' => 'ባለ 6-አሃዝ የማረጋገጫ ኮድ (OTP) ወደ ኢሜይልዎ ተልኳል:: እባክዎ ኢሜይልዎን ያረጋግጡ (6-digit OTP sent to your email).',
            'cooldown_seconds' => self::RESEND_COOLDOWN_SECONDS,
            'expires_in_minutes' => self::OTP_TTL_MINUTES,
        ];
    }

    /**
     * Verify submitted OTP against database hash.
     */
    public function verifyOtp(string $email, string $otp): array
    {
        $normalizedEmail = strtolower(trim($email));

        $record = EmailVerification::where('email', $normalizedEmail)
            ->whereNull('verified_at')
            ->latest()
            ->first();

        if (!$record) {
            return [
                'success' => false,
                'message' => 'ምንም ንቁ የማረጋገጫ ኮድ አልተገኘም፤ እባክዎ አዲስ ኮድ ይጠይቁ (No active OTP found. Please request a new code).',
                'status_code' => 422,
            ];
        }

        if ($record->isExpired()) {
            return [
                'success' => false,
                'message' => 'የማረጋገጫ ኮዱ 5 ደቂቃ ስላለፈው ጊዜው አልቋል፤ እባክዎ አዲስ ኮድ ይጠይቁ (OTP has expired after 5 minutes. Please request a new one).',
                'status_code' => 422,
            ];
        }

        if ($record->attempts >= self::MAX_ATTEMPTS) {
            return [
                'success' => false,
                'message' => 'የሙከራዎች ብዛት አልፏል፤ ይህ ኮድ ዋጋ አጥቷል:: እባክዎ አዲስ ኮድ ይጠይቁ (Too many failed attempts. Please request a fresh OTP).',
                'status_code' => 429,
            ];
        }

        // Verify hash
        if (!Hash::check(trim($otp), $record->otp_hash)) {
            $record->increment('attempts');
            $remaining = self::MAX_ATTEMPTS - $record->attempts;
            $remainingNotice = $remaining > 0 ? "የቀሩ ሙከራዎች: {$remaining}" : "ሙከራዎች አልቀዋል፤ አዲስ ኮድ ይጠይቁ::";

            return [
                'success' => false,
                'message' => "የተሳሳተ የማረጋገጫ ኮድ:: {$remainingNotice} (Invalid OTP code).",
                'remaining_attempts' => max(0, $remaining),
                'status_code' => 422,
            ];
        }

        // Success: Generate single-use verification token valid for 30 minutes
        $verificationToken = Str::random(60);

        $record->update([
            'verified_at' => now(),
            'verification_token' => $verificationToken,
        ]);

        return [
            'success' => true,
            'message' => 'ኢሜይልዎ በተሳካ ሁኔታ ተረጋግጧል! አሁን የፕሮጀክት ዝርዝርዎን ማቅረብ ይችላሉ (Email verified successfully!).',
            'verification_token' => $verificationToken,
        ];
    }

    /**
     * Consume the verification token upon project request submission (Single-use protection).
     */
    public function consumeToken(string $email, string $token): bool
    {
        $normalizedEmail = strtolower(trim($email));

        $record = EmailVerification::where('email', $normalizedEmail)
            ->where('verification_token', $token)
            ->whereNotNull('verified_at')
            ->whereNull('used_at')
            ->where('verified_at', '>=', now()->subMinutes(30))
            ->first();

        if (!$record) {
            return false;
        }

        $record->update(['used_at' => now()]);
        return true;
    }
}
