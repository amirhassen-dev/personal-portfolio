<?php

namespace App\Mail;

use App\Models\Message;
use App\Models\ProfileSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendAdminReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public Message $projectRequest;
    public string $replyMessage;
    public string $dashboardUrl;

    public function __construct(Message $projectRequest, string $replyMessage, string $dashboardUrl)
    {
        $this->projectRequest = $projectRequest;
        $this->replyMessage = $replyMessage;
        $this->dashboardUrl = $dashboardUrl;
    }

    public function envelope(): Envelope
    {
        $profile = ProfileSetting::first();
        $brand = $profile?->developer_name ?: config('app.name', 'Portfolio');

        return new Envelope(
            subject: "[{$brand}] አዲስ ምላሽ ለፕሮጀክት ጥያቄዎ / New Reply to Your Project Request",
            from: new Address(config('mail.from.address', 'noreply@portfolio.com'), $brand)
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
        $clientName = htmlspecialchars($this->projectRequest->sender_name, ENT_QUOTES, 'UTF-8');
        $replyText = nl2br(htmlspecialchars($this->replyMessage, ENT_QUOTES, 'UTF-8'));
        $projectType = htmlspecialchars($this->projectRequest->project_type ?: 'General Project Inquiry', ENT_QUOTES, 'UTF-8');
        $status = ucfirst(str_replace('_', ' ', $this->projectRequest->status ?: 'Pending'));

        return "
<!DOCTYPE html>
<html>
<head>
  <meta charset='utf-8'>
  <title>New Reply to Your Project Request</title>
</head>
<body style='margin:0;padding:24px;background-color:#080b11;font-family:-apple-system,BlinkMacSystemFont,\"Segoe UI\",Roboto,Helvetica,Arial,sans-serif;color:#f1f5f9;'>
  <div style='max-width:580px;margin:0 auto;background:#0e1628;border:1px solid rgba(6,182,212,0.3);border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,0.5);'>
    
    <!-- Top Accent Bar -->
    <div style='height:4px;background:linear-gradient(90deg,#06b6d4,#10b981,#a855f7);'></div>
    
    <div style='padding:32px 28px;'>
      <div style='display:inline-block;padding:4px 12px;border-radius:999px;background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.4);color:#34d399;font-size:11px;font-family:monospace;text-transform:uppercase;margin-bottom:16px;'>
        PROJECT UPDATE &bull; {$status}
      </div>
      
      <h2 style='margin:0 0 12px 0;font-size:22px;color:#ffffff;font-weight:700;'>
        ሰላም {$clientName} 👋
      </h2>
      
      <p style='margin:0 0 20px 0;font-size:14px;color:#cbd5e1;line-height:1.6;'>
        ለላኩት የፕሮጀክት ጥያቄ (<strong>{$projectType}</strong>) አዲስ ምላሽ ተሰጥቷል::
      </p>
      
      <!-- Reply Box -->
      <div style='background:#070b14;border-left:4px solid #06b6d4;border-radius:8px;padding:18px 20px;margin-bottom:24px;'>
        <div style='font-size:11px;color:#06b6d4;font-family:monospace;margin-bottom:8px;text-transform:uppercase;'>የአስተዳዳሪው ምላሽ (Admin Response):</div>
        <div style='font-size:14px;color:#f8fafc;line-height:1.6;'>
          {$replyText}
        </div>
      </div>
      
      <!-- CTA Button -->
      <div style='text-align:center;margin:32px 0;'>
        <a href='{$this->dashboardUrl}' style='display:inline-block;background:linear-gradient(90deg,#06b6d4,#10b981);color:#000000;font-weight:bold;font-size:14px;text-decoration:none;padding:14px 28px;border-radius:12px;box-shadow:0 0 20px rgba(6,182,212,0.4);'>
          ወደ ደንበኛ ዳሽቦርድ ይሂዱ (Open Client Dashboard) &rarr;
        </a>
      </div>
      
      <p style='margin:0;font-size:12px;color:#64748b;line-height:1.5;text-align:center;'>
        የተሟላውን የውይይት ታሪክ ለመመልከት እና ተጨማሪ መልዕክት ለመላክ ከላይ ያለውን አዝራር ይጫኑ::
      </p>
    </div>
    
    <div style='background:#0a0f1d;padding:16px 28px;border-top:1px solid rgba(255,255,255,0.06);text-align:center;font-size:11px;color:#64748b;'>
      Secure Client Communication Portal &bull; Powered by Laravel & Vue 3
    </div>
  </div>
</body>
</html>";
    }
}
