<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VisitorRegistrationReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly Registration $registration)
    {
        $this->registration->loadMissing(['event', 'organization']);
    }

    public function envelope(): Envelope
    {
        $fromAddress = config('mail.from.address') ?: 'noreply@eventflow.local';
        $orgName = $this->registration->organization?->name ?: config('mail.from.name', 'EventFlow');

        return new Envelope(
            from: new Address($fromAddress, $orgName),
            subject: 'Registration Received ['.$this->registration->reference_code.'] — '.$this->registration->event->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.visitor-received',
        );
    }
}
