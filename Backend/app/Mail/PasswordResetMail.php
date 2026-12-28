<?php

namespace App\Mail;

use App\Models\ProfileSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $recipientName;
    public string $resetUrl;
    public int $expiresInMinutes;

    public function __construct(string $recipientName, string $resetUrl, int $expiresInMinutes = 60)
    {
        $this->recipientName = $recipientName;
        $this->resetUrl = $resetUrl;
        $this->expiresInMinutes = $expiresInMinutes;
    }

    public function envelope(): Envelope
    {
        $profile = ProfileSetting::first();
        $brand = $profile?->brand_name ?: config('app.name', 'DEV.CRAFT');

        return new Envelope(
            subject: "[{$brand}] Password Reset Request",
            from: new Address(config('mail.from.address', 'noreply@portfolio.com'), $brand)
        );
    }

    public function content(): Content
    {
        $name = htmlspecialchars($this->recipientName, ENT_QUOTES, 'UTF-8');
        $url = htmlspecialchars($this->resetUrl, ENT_QUOTES, 'UTF-8');
        $minutes = (int) $this->expiresInMinutes;

        return new Content(
            htmlString: "
<!DOCTYPE html>
<html>
<head><meta charset='utf-8'><title>Password Reset</title></head>
<body style='margin:0;padding:24px;background-color:#080b11;font-family:-apple-system,BlinkMacSystemFont,\"Segoe UI\",Roboto,sans-serif;color:#f1f5f9;'>
  <div style='max-width:540px;margin:0 auto;background:#0e1628;border:1px solid rgba(6,182,212,0.3);border-radius:16px;overflow:hidden;'>
    <div style='height:4px;background:linear-gradient(90deg,#06b6d4,#10b981);'></div>
    <div style='padding:32px 28px;'>
      <h2 style='margin:0 0 12px;font-size:20px;color:#fff;'>Reset your password</h2>
      <p style='margin:0 0 20px;font-size:14px;color:#cbd5e1;line-height:1.6;'>
        Hello {$name}, we received a request to reset the password for your account. This link expires in <strong>{$minutes} minutes</strong>.
      </p>
      <div style='text-align:center;margin:28px 0;'>
        <a href='{$url}' style='display:inline-block;background:linear-gradient(90deg,#22d3ee,#2dd4bf);color:#041016;font-weight:700;font-size:14px;text-decoration:none;padding:12px 26px;border-radius:999px;'>
          Reset Password
        </a>
      </div>
      <p style='margin:0;font-size:12px;color:#64748b;line-height:1.6;'>
        If you did not request a password reset, you can safely ignore this email. Your account remains secure.
      </p>
    </div>
  </div>
</body>
</html>"
        );
    }
}
