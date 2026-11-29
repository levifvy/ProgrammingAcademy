<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactUsMailable extends Mailable
{
    use Queueable, SerializesModels;

    public array $contacto;

    public function __construct(array $contacto)
    {
        $this->contacto = $contacto;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tensor Academy — ' . ($this->contacto['subject'] ?? 'Nuevo mensaje de contacto'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contactUs',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
