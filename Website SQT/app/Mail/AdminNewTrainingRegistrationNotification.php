<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminNewTrainingRegistrationNotification extends Mailable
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
        $replyAddress = !empty($this->details['email']) ? $this->details['email'] : $fromAddress;

        return new Envelope(
            from: new Address($fromAddress, $fromName),
            replyTo: [
                new Address($replyAddress, (string) ($this->details['name'] ?? $fromName)),
            ],
            subject: 'New Training Registration — ' . ($this->details['name'] ?? 'Participant') . ' (' . ($this->details['training'] ?? 'NDT') . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-new-training-registration',
        );
    }
}
