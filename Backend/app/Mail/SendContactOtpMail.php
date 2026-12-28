<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendContactOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $name;
    public string $otp;
    public int $expiresInMinutes;

    public function __construct(string $name, string $otp, int $expiresInMinutes = 5)
    {
        $this->name = $name;
        $this->otp = $otp;
        $this->expiresInMinutes = $expiresInMinutes;
    }

    public function envelope(): Envelope
    {
        $brand = config('app.name', 'Portfolio');
        return new Envelope(
            subject: "[{$brand}] የእርስዎ የማረጋገጫ ኮድ / Your Verification Code ({$this->otp})",
            from: new Address(config('mail.from.address', 'noreply@portfolio.com'), config('mail.from.name', 'Portfolio Verification'))
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: $this->buildHtml()
        );
    }

    private function buildHtml(): string
    {
        return "
<!DOCTYPE html>
<html>
<head>
  <meta charset='utf-8'>
  <title>Your Verification Code</title>
</head>
<body style='margin:0;padding:24px;background-color:#080b11;font-family:-apple-system,BlinkMacSystemFont,\"Segoe UI\",Roboto,Helvetica,Arial,sans-serif;color:#f1f5f9;'>
  <div style='max-width:540px;margin:0 auto;background:#0e1628;border:1px solid rgba(6,182,212,0.3);border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,0.5);'>
    
    <!-- Top Accent Bar -->
    <div style='height:4px;background:linear-gradient(90deg,#06b6d4,#10b981,#a855f7);'></div>
    
    <div style='padding:32px 28px;'>
      <div style='display:inline-block;padding:4px 12px;border-radius:999px;background:rgba(6,182,212,0.15);border:1px solid rgba(6,182,212,0.4);color:#22d3ee;font-size:11px;font-family:monospace;text-transform:uppercase;margin-bottom:16px;'>
        EMAIL VERIFICATION
      </div>
      
      <h2 style='margin:0 0 12px 0;font-size:22px;color:#ffffff;font-weight:700;'>
        ሰላም " . htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8') . " 👋 (Hello!)
      </h2>
      
      <p style='margin:0 0 8px 0;font-size:14px;color:#cbd5e1;line-height:1.6;'>
        በፖርትፎሊዮ ፕሮጀክት ማቅረቢያ ቅጽ ላይ ለተላከው ጥያቄዎ ኢሜይልዎን ለማረጋገጥ የሚከተለውን ባለ 6-አሃዝ የማረጋገጫ ኮድ (OTP) ይጠቀሙ::
      </p>
      <p style='margin:0 0 24px 0;font-size:13px;color:#94a3b8;line-height:1.5;'>
        Please use the 6-digit verification code below to verify your email address and submit your project request.
      </p>
      
      <!-- OTP Box -->
      <div style='background:#070b14;border:1px dashed rgba(6,182,212,0.5);border-radius:12px;padding:20px;text-align:center;margin-bottom:24px;'>
        <span style='font-size:34px;font-family:Consolas,monospace,sans-serif;font-weight:800;letter-spacing:10px;color:#22d3ee;text-shadow:0 0 15px rgba(6,182,212,0.6);'>
          {$this->otp}
        </span>
      </div>
      
      <p style='margin:0 0 12px 0;font-size:12px;color:#cbd5e1;line-height:1.5;'>
        ⏱️ <strong>ይህ ኮድ የሚያገለግለው ለ {$this->expiresInMinutes} ደቂቃዎች ብቻ ነው (This code expires in {$this->expiresInMinutes} minutes).</strong>
      </p>
      
      <p style='margin:0;font-size:12px;color:#64748b;line-height:1.5;'>
        ይህንን ኮድ እርስዎ ካልጠየቁት፣ እባክዎ ይህንን መልዕክት ችላ ይበሉት:: (If you did not request this, please ignore this email).
      </p>
    </div>
    
    <div style='background:#0a0f1d;padding:16px 28px;border-top:1px solid rgba(255,255,255,0.06);text-align:center;font-size:11px;color:#64748b;'>
      Secure Portfolio Verification System &bull; Powered by Laravel & Vue 3
    </div>
  </div>
</body>
</html>";
    }
}
