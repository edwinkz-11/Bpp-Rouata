<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Pemberitahuan pesan baru. Nama, kontak, dan isi pesan sengaja tidak ikut agar data pribadi tetap di dashboard. */
class PesanMasuk extends Mailable
{
    public function __construct(public ContactMessage $pesan) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Pesan baru di website BPP Routa: '.ContactMessage::TYPES[$this->pesan->type]);
    }

    public function content(): Content
    {
        return new Content(text: 'mail.pesan-masuk', with: [
            'jenis' => ContactMessage::TYPES[$this->pesan->type],
            'tautan' => route('admin.messages.show', $this->pesan),
        ]);
    }
}
