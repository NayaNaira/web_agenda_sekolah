<?php

namespace App\Mail;

use App\Models\TiketBantuan;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Notifikasi tiket bantuan untuk Admin sekolah / Super Admin.
 * Balas (Reply-To) langsung menuju email pengirim tiket.
 */
class TiketBantuanMail extends Mailable
{
    public function __construct(public TiketBantuan $tiket)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->tiket->email_pengirim, $this->tiket->nama_pengirim)],
            subject: "[Tiket {$this->tiket->nomor}] Bantuan dari {$this->tiket->nama_pengirim}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.tiket-bantuan');
    }
}
