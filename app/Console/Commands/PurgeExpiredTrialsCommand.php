<?php

namespace App\Console\Commands;

use App\Mail\TrialPurgedMail;
use App\Models\EmailLog;
use App\Models\Event;
use App\Models\EventTeamMember;
use App\Models\Organization;
use App\Models\Registration;
use App\Models\ScanLog;
use App\Models\Setting;
use App\Models\Subscription;
use App\Services\AuditLogger;
use App\Services\DynamicMailConfigService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PurgeExpiredTrialsCommand extends Command
{
    protected $signature = 'trial:purge-expired';

    protected $description = 'Permanently delete events, leads, QR images, and scan logs for expired 5-day free trial accounts.';

    public function handle(DynamicMailConfigService $mailConfigService): int
    {
        $retentionDays = (int) Setting::getValue('trial_retention_days', 5);
        $now = now();

        $expiredTrials = Subscription::withoutGlobalScope('organization')
            ->with('organization.owner')
            ->where('is_trial', true)
            ->whereIn('status', ['active', 'expired'])
            ->where(function ($q) use ($now) {
                $q->where('trial_ends_at', '<=', $now)
                    ->orWhere(function ($q2) use ($now) {
                        $q2->whereNull('trial_ends_at')
                            ->where('expires_at', '<=', $now);
                    });
            })
            ->get();

        $purgedOrgs = 0;

        foreach ($expiredTrials as $trialSubscription) {
            /** @var Organization|null $organization */
            $organization = $trialSubscription->organization;
            if (! $organization) {
                $trialSubscription->update(['status' => 'purged']);
                continue;
            }

            // Do not purge if the organization upgraded to an active paid plan
            $hasActivePaid = Subscription::withoutGlobalScope('organization')
                ->where('organization_id', $organization->id)
                ->where('is_trial', false)
                ->where('status', 'active')
                ->where(function ($q) use ($now) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', $now);
                })
                ->exists();

            if ($hasActivePaid) {
                $trialSubscription->update(['status' => 'expired']);
                continue;
            }

            // Delete QR images, photo uploads, and event banners from storage
            $qrPaths = Registration::withoutGlobalScope('organization')
                ->where('organization_id', $organization->id)
                ->whereNotNull('qr_image_path')
                ->pluck('qr_image_path');

            foreach ($qrPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            $photoPaths = Registration::withoutGlobalScope('organization')
                ->where('organization_id', $organization->id)
                ->whereNotNull('photo_path')
                ->pluck('photo_path');

            foreach ($photoPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            $bannerPaths = Event::withoutGlobalScope('organization')
                ->where('organization_id', $organization->id)
                ->whereNotNull('banner_path')
                ->pluck('banner_path');

            foreach ($bannerPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            Storage::disk('public')->deleteDirectory("qrcodes/org_{$organization->id}");

            DB::transaction(function () use ($organization, $trialSubscription) {
                ScanLog::withoutGlobalScope('organization')
                    ->where('organization_id', $organization->id)
                    ->delete();

                EmailLog::where('organization_id', $organization->id)->delete();

                Registration::withoutGlobalScope('organization')
                    ->where('organization_id', $organization->id)
                    ->delete();

                EventTeamMember::withoutGlobalScope('organization')
                    ->where('organization_id', $organization->id)
                    ->delete();

                Event::withoutGlobalScope('organization')
                    ->where('organization_id', $organization->id)
                    ->delete();

                $trialSubscription->update([
                    'status' => 'purged',
                    'used_visitors' => 0,
                ]);

                AuditLogger::log(
                    'trial.purged',
                    $trialSubscription,
                    ['organization_id' => $organization->id, 'purged_at' => now()->toIso8601String()],
                    $organization->id,
                    null
                );
            });

            if ($organization->owner?->email) {
                try {
                    $mailConfigService->apply();
                    Mail::to($organization->owner->email)->send(new TrialPurgedMail($organization, $retentionDays));
                } catch (Throwable) {
                    // Do not fail purge batch if SMTP is unreachable
                }
            }

            $purgedOrgs++;
        }

        $this->info("Purged {$purgedOrgs} expired free trial organization(s).");

        return self::SUCCESS;
    }
}
