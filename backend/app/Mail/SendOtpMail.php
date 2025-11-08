<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp; 
    public function __construct(string $otp)
    {
        $this->otp = $otp;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode OTP Reset Password Anda',
        );
    }

    // app/Mail/SendOtpMail.php
    public function content(): Content{
    return new Content(
        view: 'emails.otp', // Ganti htmlString dengan View Blade
        // ATAU tetap pakai htmlString tapi pastikan formatnya valid
        htmlString: "<h1>Kode OTP Anda</h1><p>Gunakan kode ini untuk reset password: <strong>{$this->otp}</strong></p><p>Kode ini hanya berlaku 1 menit.</p>",
    );
}
}