<?php

use App\Mail\SendContactOtpMail;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('mail:test {email}', function (string $email) {
    $mailer = config('mail.default');
    $this->info("Testing real email delivery to: {$email}");
    $this->info("Current Mailer: {$mailer}");
    $this->info("From Address: " . config('mail.from.address'));

    try {
        Mail::to($email)->send(new SendContactOtpMail('Test Client', '123456', 5));
        $this->info(" SUCCESS: Email successfully delivered to {$email} via {$mailer}!");
    } catch (\Throwable $e) {
        $this->error(" ERROR: Failed to deliver email: " . $e->getMessage());
    }
})->purpose('Test real email delivery for OTP verification');
