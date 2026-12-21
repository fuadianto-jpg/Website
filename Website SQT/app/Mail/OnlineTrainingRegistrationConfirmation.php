<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OnlineTrainingRegistrationConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly array $details,
    ) {
    }

    public function envelope(): Envelope
    {
        $fromAddress = (string) config('mail.from.address', 'admin@saranaqt.com');
        $fromName = (string) config('mail.from.name', 'PT Sarana Quality Teknik');

        return new Envelope(
            from: new Address($fromAddress, $fromName),
            replyTo: [
                new Address($fromAddress, $fromName),
            ],
            subject: 'Training Registration Received — ' . ($this->details['training'] ?? 'PT Sarana Quality Teknik'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.online-training-confirmation',
        );
    }
}
