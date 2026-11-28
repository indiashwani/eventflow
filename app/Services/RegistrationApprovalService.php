<?php

namespace App\Services;

use App\Jobs\SendApprovedQrInvitationJob;
use App\Mail\RegistrationDeclinedMail;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use RuntimeException;

class RegistrationApprovalService
{
    public function __construct(
        private readonly QuotaService $quotaService,
        private readonly QrTicketService $qrTicketService,
        private readonly DynamicMailConfigService $mailConfigService,
    ) {}

    public function generateUniqueReferenceCode(Event $event): string
    {
        $year = now()->format('Y');
        $prefix = "EVT-{$year}-";
        $nextNumber = (int) Registration::withoutGlobalScope('organization')->max('id') + 1;

        do {
            $code = $prefix.str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);
            $exists = Registration::withoutGlobalScope('organization')
                ->where('reference_code', $code)
                ->exists();
            $nextNumber++;
        } while ($exists);

        return $code;
    }

    public function approve(Registration $registration, ?User $actor = null, bool $syncDelivery = true): Registration
    {
        $approved = DB::transaction(function () use ($registration, $actor) {
            /** @var Registration $locked */
            $locked = Registration::withoutGlobalScope('organization')
                ->with(['organization', 'event'])
                ->lockForUpdate()
                ->findOrFail($registration->id);

            if ($locked->status === 'approved') {
                return $locked;
            }

            if ($locked->status === 'cancelled') {
                throw new RuntimeException('Cancelled registrations cannot be approved.');
            }

            if (! $this->quotaService->canAcceptMoreVisitors($locked->organization, 1)) {
                throw new RuntimeException('Visitor capacity quota exhausted for this organization. Please upgrade or add + capacity blocks.');
            }

            $tokens = $this->qrTicketService->generateSignedToken($locked);

            $locked->forceFill([
                'status' => 'approved',
                'signed_token' => $tokens['signed_token'],
                'qr_token_hash' => $tokens['qr_token_hash'],
                'approved_by' => $actor?->id,
                'approved_at' => now(),
                'approval_token' => null,
                'approval_token_expires_at' => null,
            ])->save();

            $this->qrTicketService->ensureQrImageStored($locked);
            $this->quotaService->syncUsedVisitors($locked->organization);

            AuditLogger::log(
                'registration.approved',
                $locked,
                ['reference_code' => $locked->reference_code],
                $locked->organization_id,
                $actor?->id
            );

            return $locked->fresh(['organization', 'event']);
        });

        if ($syncDelivery) {
            SendApprovedQrInvitationJob::dispatchSync($approved->id);
        } else {
            SendApprovedQrInvitationJob::dispatch($approved->id);
        }

        return $approved;
    }

    public function decline(Registration $registration, ?User $actor = null, ?string $reason = null): Registration
    {
        $declined = DB::transaction(function () use ($registration, $actor, $reason) {
            /** @var Registration $locked */
            $locked = Registration::withoutGlobalScope('organization')
                ->with(['organization', 'event'])
                ->lockForUpdate()
                ->findOrFail($registration->id);

            if ($locked->status === 'declined') {
                return $locked;
            }

            $locked->forceFill([
                'status' => 'declined',
                'declined_by' => $actor?->id,
                'declined_at' => now(),
                'decline_reason' => $reason,
                'approval_token' => null,
                'approval_token_expires_at' => null,
                'signed_token' => null,
                'qr_token_hash' => null,
            ])->save();

            $this->quotaService->syncUsedVisitors($locked->organization);

            AuditLogger::log(
                'registration.declined',
                $locked,
                ['reason' => $reason],
                $locked->organization_id,
                $actor?->id
            );

            return $locked->fresh(['organization', 'event']);
        });

        try {
            $this->mailConfigService->apply();
            Mail::to($declined->email)->send(new RegistrationDeclinedMail($declined));
        } catch (\Throwable) {
            // Do not fail decline decision if SMTP is temporarily unreachable
        }

        return $declined;
    }

    public function revoke(Registration $registration, ?User $actor = null): Registration
    {
        return DB::transaction(function () use ($registration, $actor) {
            /** @var Registration $locked */
            $locked = Registration::withoutGlobalScope('organization')
                ->with('organization')
                ->lockForUpdate()
                ->findOrFail($registration->id);

            $locked->forceFill([
                'status' => 'cancelled',
                'signed_token' => null,
                'qr_token_hash' => null,
                'approval_token' => Str::random(64),
                'approval_token_expires_at' => now()->addDays(14),
            ])->save();

            $this->quotaService->syncUsedVisitors($locked->organization);

            AuditLogger::log(
                'registration.revoked',
                $locked,
                ['reference_code' => $locked->reference_code],
                $locked->organization_id,
                $actor?->id
            );

            return $locked;
        });
    }
}
