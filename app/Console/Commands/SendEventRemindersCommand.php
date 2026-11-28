<?php

namespace App\Console\Commands;

use App\Jobs\SendEventReminderJob;
use App\Models\Event;
use App\Models\Registration;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SendEventRemindersCommand extends Command
{
    protected $signature = 'events:send-reminders';

    protected $description = 'Dispatch multi-stage pre-event email reminders (10d, 5d, and 3x 1d-before slots) with strict idempotency.';

    public function handle(): int
    {
        $now = now();
        $dispatched = 0;

        $events = Event::withoutGlobalScope('organization')
            ->with('organization')
            ->where('status', 'published')
            ->where('event_start_at', '>', $now)
            ->get();

        foreach ($events as $event) {
            if ($event->reminder_preference === 'none') {
                continue;
            }

            $hoursUntilEvent = $now->diffInHours($event->event_start_at, false);

            // Stage 1: 10 Days Before Event (~240 hours, window 228..252h)
            if (in_array($event->reminder_preference, ['both', '10_days'], true)
                && $hoursUntilEvent <= 252
                && $hoursUntilEvent >= 216) {
                $dispatched += $this->dispatchStage(
                    $event,
                    'reminder_10d_sent_at',
                    'reminder_10d',
                    '10 Days To Go',
                    '10-Day Countdown: Your Pass & Event Details'
                );
            }

            // Stage 2: 5 Days Before Event (~120 hours, window 108..132h)
            if (in_array($event->reminder_preference, ['both', '5_days'], true)
                && $hoursUntilEvent <= 132
                && $hoursUntilEvent >= 96) {
                $dispatched += $this->dispatchStage(
                    $event,
                    'reminder_5d_sent_at',
                    'reminder_5d',
                    '5 Days To Go',
                    '5-Day Reminder: Get Ready for the Event'
                );
            }

            // Stage 3: 1 Day Before Event (Morning 09:00, Afternoon 14:00, Evening 19:00)
            $tomorrowDate = $now->copy()->addDay()->toDateString();
            if ($event->event_start_at->toDateString() === $tomorrowDate) {
                $slots = $this->resolveEveSlots($event, $now);
                foreach ($slots as $slot) {
                    $dispatched += $this->dispatchStage(
                        $event,
                        $slot['column'],
                        $slot['type'],
                        $slot['label'],
                        $slot['headline'],
                        onlyUncheckedIn: true
                    );
                }
            }
        }

        $this->info("Dispatched {$dispatched} reminder email jobs.");

        return self::SUCCESS;
    }

    private function resolveEveSlots(Event $event, Carbon $now): array
    {
        $configured = $event->reminder_eve_times ?: ['09:00', '14:00', '19:00'];
        $morningTime = $configured[0] ?? '09:00';
        $afternoonTime = $configured[1] ?? '14:00';
        $eveningTime = $configured[2] ?? '19:00';

        $today = $now->toDateString();
        $morningAt = Carbon::parse("{$today} {$morningTime}");
        $afternoonAt = Carbon::parse("{$today} {$afternoonTime}");
        $eveningAt = Carbon::parse("{$today} {$eveningTime}");

        $active = [];

        if ($now->gte($morningAt) && $now->lt($afternoonAt)) {
            $active[] = [
                'column' => 'reminder_1d_morning_sent_at',
                'type' => 'reminder_1d_morning',
                'label' => 'Tomorrow Morning Alert (09:00 AM)',
                'headline' => 'Your Event Is Tomorrow — Morning Briefing & QR Pass',
            ];
        }

        if ($now->gte($afternoonAt) && $now->lt($eveningAt)) {
            $active[] = [
                'column' => 'reminder_1d_afternoon_sent_at',
                'type' => 'reminder_1d_afternoon',
                'label' => 'Tomorrow Afternoon Alert (02:00 PM)',
                'headline' => "Don't Forget Your Event Tomorrow — Gate & Venue Guide",
            ];
        }

        if ($now->gte($eveningAt)) {
            $active[] = [
                'column' => 'reminder_1d_evening_sent_at',
                'type' => 'reminder_1d_evening',
                'label' => 'Tomorrow Final Reminder (07:00 PM)',
                'headline' => 'Final Reminder for Tomorrow — Keep Your QR Pass Ready',
            ];
        }

        return $active;
    }

    private function dispatchStage(
        Event $event,
        string $timestampColumn,
        string $stageType,
        string $stageLabel,
        string $headline,
        bool $onlyUncheckedIn = false
    ): int {
        $count = 0;

        $query = Registration::withoutGlobalScope('organization')
            ->where('event_id', $event->id)
            ->where('status', 'approved')
            ->whereNull($timestampColumn);

        if ($onlyUncheckedIn) {
            $query->whereNull('checked_in_at');
        }

        $registrations = $query->get();

        foreach ($registrations as $registration) {
            $updated = DB::table('registrations')
                ->where('id', $registration->id)
                ->whereNull($timestampColumn)
                ->update([$timestampColumn => now()]);

            if ($updated === 1) {
                $notificationKey = "event_{$event->id}_reg_{$registration->id}_{$stageType}";
                SendEventReminderJob::dispatch(
                    $registration->id,
                    $stageType,
                    $stageLabel,
                    $headline,
                    $notificationKey
                );
                $count++;
            }
        }

        return $count;
    }
}
