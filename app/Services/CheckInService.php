<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Registration;
use App\Models\ScanLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CheckInService
{
    public function __construct(
        private readonly QrTicketService $qrTicketService,
    ) {}

    public function verifyAndCheckIn(
        Event $event,
        string $rawTokenInput,
        User $scanner,
        string $gateName = 'Main Gate',
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): array {
        $verified = $this->qrTicketService->verifySignedToken($rawTokenInput);

        if (! $verified) {
            $hash = hash('sha256', trim($rawTokenInput));
            $this->recordLog($event, null, $scanner, $gateName, $hash, 'invalid', 'INVALID QR — Signature verification failed. Entry Denied.', $ipAddress, $userAgent);

            return [
                'status' => 'invalid',
                'banner' => 'red',
                'title' => 'INVALID QR — ENTRY DENIED / GATE OUT',
                'message' => 'Unrecognized or tampered QR token.',
                'visitor' => null,
            ];
        }

        if ($verified['event_id'] !== $event->id) {
            $this->recordLog($event, null, $scanner, $gateName, $verified['qr_token_hash'], 'invalid', 'INVALID QR — Pass belongs to another event.', $ipAddress, $userAgent);

            return [
                'status' => 'invalid',
                'banner' => 'red',
                'title' => 'WRONG EVENT — ENTRY DENIED',
                'message' => 'This QR pass is not valid for this event.',
                'visitor' => null,
            ];
        }

        return DB::transaction(function () use ($event, $verified, $scanner, $gateName, $ipAddress, $userAgent) {
            /** @var Registration|null $registration */
            $registration = Registration::withoutGlobalScope('organization')
                ->where('id', $verified['registration_id'])
                ->where('event_id', $event->id)
                ->where('qr_token_hash', $verified['qr_token_hash'])
                ->lockForUpdate()
                ->first();

            if (! $registration) {
                $this->recordLog($event, null, $scanner, $gateName, $verified['qr_token_hash'], 'invalid', 'INVALID QR — Ticket not found or revoked.', $ipAddress, $userAgent);

                return [
                    'status' => 'invalid',
                    'banner' => 'red',
                    'title' => 'INVALID QR — ENTRY DENIED / GATE OUT',
                    'message' => 'Ticket not found or has been revoked.',
                    'visitor' => null,
                ];
            }

            if ($registration->status !== 'approved') {
                $msg = 'Registration status is '.strtoupper($registration->status).' — Entry Denied.';
                $this->recordLog($event, $registration, $scanner, $gateName, $verified['qr_token_hash'], 'invalid', $msg, $ipAddress, $userAgent);

                return [
                    'status' => 'invalid',
                    'banner' => 'red',
                    'title' => 'UNAPPROVED PASS — ENTRY DENIED',
                    'message' => $msg,
                    'visitor' => $this->formatVisitorPayload($registration),
                ];
            }

            if ($registration->checked_in_at !== null) {
                $firstTime = $registration->checked_in_at->format('h:i A');
                $firstScanner = $registration->checkedInBy?->name ?? 'Gate Staff';
                $msg = "Already Checked-In at {$firstTime} — Duplicate Entry Blocked";

                $this->recordLog($event, $registration, $scanner, $gateName, $verified['qr_token_hash'], 'duplicate', $msg, $ipAddress, $userAgent);

                return [
                    'status' => 'duplicate',
                    'banner' => 'amber',
                    'title' => 'ALREADY SCANNED — DUPLICATE ENTRY BLOCKED',
                    'message' => $msg,
                    'previous_checkin_at' => $firstTime,
                    'previous_scanned_by' => $firstScanner,
                    'visitor' => $this->formatVisitorPayload($registration),
                ];
            }

            $registration->forceFill([
                'checked_in_at' => now(),
                'checked_in_by' => $scanner->id,
                'checked_in_gate' => $gateName,
            ])->save();

            $this->recordLog($event, $registration, $scanner, $gateName, $verified['qr_token_hash'], 'valid', 'GENUINE PASS — ENTRY ALLOWED', $ipAddress, $userAgent);

            return [
                'status' => 'valid',
                'banner' => 'green',
                'title' => 'GENUINE PASS — ENTRY ALLOWED',
                'message' => 'Welcome, '.$registration->full_name.'! Checked in at '.now()->format('h:i A'),
                'visitor' => $this->formatVisitorPayload($registration->fresh()),
            ];
        });
    }

    public function manualCheckIn(
        Event $event,
        Registration $registration,
        User $scanner,
        string $reason,
        string $gateName = 'Main Gate',
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): array {
        return DB::transaction(function () use ($event, $registration, $scanner, $reason, $gateName, $ipAddress, $userAgent) {
            /** @var Registration $locked */
            $locked = Registration::withoutGlobalScope('organization')
                ->where('id', $registration->id)
                ->where('event_id', $event->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== 'approved') {
                return [
                    'status' => 'invalid',
                    'banner' => 'red',
                    'title' => 'CANNOT CHECK IN UNAPPROVED VISITOR',
                    'message' => 'Only approved visitors can be manually checked in.',
                    'visitor' => $this->formatVisitorPayload($locked),
                ];
            }

            if ($locked->checked_in_at !== null) {
                $firstTime = $locked->checked_in_at->format('h:i A');
                return [
                    'status' => 'duplicate',
                    'banner' => 'amber',
                    'title' => 'ALREADY CHECKED IN',
                    'message' => "Already Checked-In at {$firstTime} — Duplicate Entry Blocked",
                    'visitor' => $this->formatVisitorPayload($locked),
                ];
            }

            $locked->forceFill([
                'checked_in_at' => now(),
                'checked_in_by' => $scanner->id,
                'checked_in_gate' => $gateName,
            ])->save();

            $this->recordLog($event, $locked, $scanner, $gateName, $locked->qr_token_hash, 'manual_checkin', "Manual check-in: {$reason}", $ipAddress, $userAgent);
            AuditLogger::log('scanner.manual_checkin', $locked, ['reason' => $reason, 'gate' => $gateName], $event->organization_id, $scanner->id);

            return [
                'status' => 'valid',
                'banner' => 'green',
                'title' => 'MANUAL CHECK-IN ALLOWED',
                'message' => 'Checked in manually by '.$scanner->name,
                'visitor' => $this->formatVisitorPayload($locked->fresh()),
            ];
        });
    }

    private function recordLog(
        Event $event,
        ?Registration $registration,
        User $scanner,
        string $gateName,
        ?string $tokenHash,
        string $result,
        string $message,
        ?string $ipAddress,
        ?string $userAgent
    ): void {
        ScanLog::create([
            'organization_id' => $event->organization_id,
            'event_id' => $event->id,
            'registration_id' => $registration?->id,
            'scanned_by' => $scanner->id,
            'gate_name' => $gateName,
            'raw_token_hash' => $tokenHash,
            'result' => $result,
            'message' => $message,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent ? substr($userAgent, 0, 250) : null,
            'scanned_at' => now(),
        ]);
    }

    private function formatVisitorPayload(Registration $registration): array
    {
        return [
            'id' => $registration->id,
            'reference_code' => $registration->reference_code,
            'full_name' => $registration->full_name,
            'email' => $registration->email,
            'phone' => $registration->phone,
            'company' => $registration->company,
            'designation' => $registration->designation,
            'city' => $registration->city,
            'ticket_category' => $registration->ticket_category,
            'status' => $registration->status,
            'checked_in_at' => $registration->checked_in_at?->format('d M Y, h:i A'),
            'checked_in_gate' => $registration->checked_in_gate,
            'custom_fields' => $registration->form_responses ?? [],
        ];
    }
}
