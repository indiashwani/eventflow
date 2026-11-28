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

class OrganizerApprovalRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $approveConfirmUrl;

    public string $declineConfirmUrl;

    public function __construct(public readonly Registration $registration)
    {
        $this->registration->loadMissing(['event', 'organization']);

        $this->approveConfirmUrl = URL::temporarySignedRoute(
            'approval.review',
            now()->addDays(14),
            ['token' => $this->registration->approval_token, 'decision' => 'approve']
        );

        $this->declineConfirmUrl = URL::temporarySignedRoute(
            'approval.review',
            now()->addDays(14),
            ['token' => $this->registration->approval_token, 'decision' => 'decline']
        );
    }

    public function envelope(): Envelope
    {
        $fromAddress = config('mail.from.address') ?: 'noreply@eventflow.local';
        $orgName = $this->registration->organization?->name ?: config('mail.from.name', 'EventFlow');

        return new Envelope(
            from: new Address($fromAddress, $orgName),
            subject: 'New Guest Registration – '.$this->registration->event->title.' ('.$this->registration->reference_code.')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.organizer-approval-request',
        );
    }
}
