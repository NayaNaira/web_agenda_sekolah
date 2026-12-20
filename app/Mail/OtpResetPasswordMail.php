<?php

namespace App\Mail;

use App\Models\Pengguna;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Kode OTP reset password. Dikirim ke email akun yang meminta reset (email yang ditulis
 * di pop-up lupa password).
 */
class OtpResetPasswordMail extends Mailable
{
    public function __construct(
        public Pengguna $pemohon,
        public string $kode,
        public int $menit,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Kode OTP reset password E-Agenda');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.otp-reset-password');
    }
}
