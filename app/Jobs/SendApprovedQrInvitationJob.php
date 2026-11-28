<?php

namespace App\Jobs;

use App\Mail\ApprovedQrInvitationMail;
use App\Models\EmailLog;
use App\Models\Registration;
use App\Services\DynamicMailConfigService;
use App\Services\QrTicketService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendApprovedQrInvitationJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public readonly int $registrationId) {}

    public function handle(
        QrTicketService $qrTicketService,
        DynamicMailConfigService $mailConfigService,
    ): void {
        /** @var Registration|null $registration */
        $registration = Registration::withoutGlobalScope('organization')
            ->with(['event', 'organization'])
            ->find($this->registrationId);

        if (! $registration || $registration->status !== 'approved') {
            return;
        }

        $mailConfigService->apply();
        $qrTicketService->ensureQrImageStored($registration);
        $qrPngBinary = $qrTicketService->generateQrPngBinary($registration);
        $qrDataUri = $qrTicketService->getQrDataUri($registration);
        $pdfBinary = $qrTicketService->buildPdfTicket($registration)->output();

        $log = EmailLog::create([
            'organization_id' => $registration->organization_id,
            'event_id' => $registration->event_id,
            'registration_id' => $registration->id,
            'recipient_email' => $registration->email,
            'email_type' => 'qr_pass',
            'subject' => 'Official Event Invitation & QR Pass – '.$registration->event->title,
            'status' => 'queued',
        ]);

        try {
            $mailerName = config('mail.default', 'smtp');
            Mail::mailer($mailerName)->to($registration->email)->send(
                new ApprovedQrInvitationMail($registration, $qrDataUri, $qrPngBinary, $pdfBinary)
            );

            $log->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } catch (Throwable $e) {
            Log::error('SendApprovedQrInvitationJob failed: '.$e->getMessage(), [
                'registration_id' => $registration->id,
                'email' => $registration->email,
            ]);

            $log->update([
                'status' => 'failed',
                'error_message' => substr($e->getMessage(), 0, 1000),
            ]);

            throw $e;
        }
    }
}
