<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Organization;
use App\Models\Registration;
use App\Models\Subscription;

class QuotaService
{
    public function getActiveSubscription(Organization $organization): ?Subscription
    {
        $subscription = Subscription::withoutGlobalScope('organization')
            ->with('plan')
            ->where('organization_id', $organization->id)
            ->where('status', 'active')
            ->latest('id')
            ->first();

        if (! $subscription) {
            return null;
        }

        if (! $subscription->isCurrentlyActive()) {
            $subscription->update(['status' => 'expired']);
            return null;
        }

        return $subscription;
    }

    public function approvedVisitorCount(Organization $organization): int
    {
        return Registration::withoutGlobalScope('organization')
            ->where('organization_id', $organization->id)
            ->where('status', 'approved')
            ->count();
    }

    public function remainingVisitorQuota(Organization $organization): int
    {
        $subscription = $this->getActiveSubscription($organization);
        if (! $subscription) {
            return 0;
        }

        return max(0, $subscription->total_visitor_quota - $this->approvedVisitorCount($organization));
    }

    public function canAcceptMoreVisitors(Organization $organization, int $additional = 1): bool
    {
        return $this->remainingVisitorQuota($organization) >= $additional;
    }

    public function canCreateEvent(Organization $organization): bool
    {
        $subscription = $this->getActiveSubscription($organization);
        if (! $subscription) {
            return false;
        }

        $maxEvents = $subscription->plan?->max_events;
        if ($maxEvents === null) {
            return true;
        }

        $currentEvents = Event::withoutGlobalScope('organization')
            ->where('organization_id', $organization->id)
            ->whereNotIn('status', ['cancelled'])
            ->count();

        return $currentEvents < $maxEvents;
    }

    public function maxTeamMembersFor(Organization $organization): int
    {
        $subscription = $this->getActiveSubscription($organization);

        return (int) ($subscription?->plan?->max_team_members ?? 2);
    }

    public function canAddTeamMember(Organization $organization, Event $event): bool
    {
        $max = $this->maxTeamMembersFor($organization);
        $current = $event->teamMembers()->where('is_active', true)->count();

        return $current < $max;
    }

    public function syncUsedVisitors(Organization $organization): void
    {
        $subscription = $this->getActiveSubscription($organization);
        if ($subscription) {
            $subscription->update([
                'used_visitors' => $this->approvedVisitorCount($organization),
            ]);
        }
    }
}
