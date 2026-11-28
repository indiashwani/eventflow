<?php

namespace App\Jobs;

use App\Mail\EventReminderMail;
use App\Models\EmailLog;
use App\Models\Registration;
use App\Services\DynamicMailConfigService;
use App\Services\QrTicketService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendEventReminderJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $registrationId,
        public readonly string $stageType,
        public readonly string $stageLabel,
        public readonly string $headline,
        public readonly string $notificationKey,
    ) {}

    public function handle(
        QrTicketService $qrTicketService,
        DynamicMailConfigService $mailConfigService,
    ): void {
        if (EmailLog::where('notification_key', $this->notificationKey)->where('status', 'sent')->exists()) {
            return;
        }

        /** @var Registration|null $registration */
        $registration = Registration::withoutGlobalScope('organization')
            ->with(['event', 'organization'])
            ->find($this->registrationId);

        if (! $registration || $registration->status !== 'approved') {
            return;
        }

        if (str_starts_with($this->stageType, 'reminder_1d_') && $registration->checked_in_at !== null) {
            return;
        }

        $mailConfigService->apply();
        $qrTicketService->ensureQrImageStored($registration);
        $qrPngBinary = $qrTicketService->generateQrPngBinary($registration);
        $qrDataUri = $qrTicketService->getQrDataUri($registration);
        $pdfBinary = $qrTicketService->buildPdfTicket($registration)->output();

        $log = EmailLog::updateOrCreate(
            ['notification_key' => $this->notificationKey],
            [
                'organization_id' => $registration->organization_id,
                'event_id' => $registration->event_id,
                'registration_id' => $registration->id,
                'recipient_email' => $registration->email,
                'email_type' => $this->stageType,
                'subject' => $this->headline.' — '.$registration->event->title,
                'status' => 'queued',
            ]
        );

        try {
            $mailerName = config('mail.default', 'smtp');
            Mail::mailer($mailerName)->to($registration->email)->send(
                new EventReminderMail($registration, $this->stageLabel, $this->headline, $qrDataUri, $qrPngBinary, $pdfBinary)
            );

            $log->update([
                'status' => 'sent',
                'sent_at' => now(),
                'error_message' => null,
            ]);
        } catch (Throwable $e) {
            $log->update([
                'status' => 'failed',
                'error_message' => substr($e->getMessage(), 0, 1000),
            ]);

            throw $e;
        }
    }
}
