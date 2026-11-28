<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class VisitorEmailVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $verifyUrl;

    public function __construct(public readonly Registration $registration)
    {
        $this->registration->loadMissing(['event', 'organization']);
        $this->verifyUrl = URL::temporarySignedRoute(
            'public.registration.verify-email',
            now()->addHours(48),
            ['token' => $this->registration->verification_token]
        );
    }

    public function envelope(): Envelope
    {
        $fromAddress = config('mail.from.address') ?: 'noreply@eventflow.local';
        $orgName = $this->registration->organization?->name ?: config('mail.from.name', 'EventFlow');

        return new Envelope(
            from: new Address($fromAddress, $orgName),
            subject: 'Verify your email for '.$this->registration->event->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.visitor-verify',
        );
    }
}
