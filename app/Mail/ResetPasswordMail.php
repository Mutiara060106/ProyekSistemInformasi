<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $namaPengguna;
    public string $resetUrl;
    public int $expireMinutes;

    public function __construct(string $namaPengguna, string $resetUrl, int $expireMinutes = 20)
    {
        $this->namaPengguna = $namaPengguna;
        $this->resetUrl = $resetUrl;
        $this->expireMinutes = $expireMinutes;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pengaturan Ulang Kata Sandi - Toko Listrik Sinar Sejahtera',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reset-password',
        );
    }
}
