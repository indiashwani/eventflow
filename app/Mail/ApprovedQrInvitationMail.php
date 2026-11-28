<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class ApprovedQrInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $ticketViewUrl;

    public function __construct(
        public readonly Registration $registration,
        public readonly string $qrDataUri,
        public readonly string $qrPngBinary,
        public readonly string $pdfBinary,
    ) {
        $this->registration->loadMissing(['event', 'organization']);
        $this->ticketViewUrl = URL::signedRoute('public.ticket.view', ['registration' => $this->registration->id]);
    }

    public function envelope(): Envelope
    {
        $fromAddress = config('mail.from.address') ?: 'noreply@eventflow.local';
        $orgName = $this->registration->organization?->name ?: config('mail.from.name', 'EventFlow');

        return new Envelope(
            from: new Address($fromAddress, $orgName),
            subject: 'Official Event Invitation & QR Pass – '.$this->registration->event->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.approved-qr-invitation',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => $this->pdfBinary, 'EventPass-'.$this->registration->reference_code.'.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
