<?php

namespace App\Mail;

use App\Models\Organization;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TrialPurgedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Organization $organization,
        public readonly int $retentionDays,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your '.$this->retentionDays.'-Day Free Trial Has Ended — Upgrade to Continue Using EventFlow',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.trial-purged',
        );
    }
}
