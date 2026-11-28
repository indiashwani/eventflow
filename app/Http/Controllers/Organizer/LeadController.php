<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Jobs\SendApprovedQrInvitationJob;
use App\Jobs\SendEventReminderJob;
use App\Models\EmailLog;
use App\Models\Event;
use App\Models\EventTeamMember;
use App\Models\Registration;
use App\Models\ScanLog;
use App\Services\AuditLogger;
use App\Services\QuotaService;
use App\Services\RegistrationApprovalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $allowedEventIds = $this->allowedEventIds($user);

        if ($user->isStaff() && empty($allowedEventIds)) {
            abort(403, 'You do not have permission to manage leads.');
        }

        $events = Event::when($user->isStaff(), fn ($q) => $q->whereIn('id', $allowedEventIds))
            ->orderBy('event_start_at', 'desc')
            ->get();

        $selectedEventId = $request->integer('event_id') ?: $events->first()?->id;
        if ($user->isStaff() && $selectedEventId && ! in_array($selectedEventId, $allowedEventIds, true)) {
            abort(403, 'Unauthorized event access.');
        }

        $tab = $request->query('tab', 'all');
        $search = trim((string) $request->query('q', ''));

        $baseQuery = Registration::with(['event', 'latestEmailLog'])
            ->when($user->isStaff(), fn ($q) => $q->whereIn('event_id', $allowedEventIds))
            ->when($selectedEventId, fn ($q) => $q->where('event_id', $selectedEventId));

        $counts = [
            'all' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'approved' => (clone $baseQuery)->where('status', 'approved')->count(),
            'declined' => (clone $baseQuery)->where('status', 'declined')->count(),
            'checked_in' => (clone $baseQuery)->where('status', 'approved')->whereNotNull('checked_in_at')->count(),
            'no_show' => (clone $baseQuery)->where('status', 'approved')->whereNull('checked_in_at')->count(),
        ];

        $registrations = (clone $baseQuery)
            ->when($tab === 'pending', fn ($q) => $q->where('status', 'pending'))
            ->when($tab === 'approved', fn ($q) => $q->where('status', 'approved'))
            ->when($tab === 'declined', fn ($q) => $q->where('status', 'declined'))
            ->when($tab === 'checked_in', fn ($q) => $q->where('status', 'approved')->whereNotNull('checked_in_at'))
            ->when($tab === 'no_show', fn ($q) => $q->where('status', 'approved')->whereNull('checked_in_at'))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('full_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('reference_code', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        $deletableEventIds = $this->deletableEventIds($user, $events->pluck('id')->all());
        $organization = $request->attributes->get('current_organization') ?? $user->organization;
        $approvalMode = $organization?->default_approval_mode ?: 'auto';

        return view('organizer.leads.index', compact(
            'events',
            'selectedEventId',
            'tab',
            'search',
            'counts',
            'registrations',
            'deletableEventIds',
            'approvalMode'
        ));
    }

    public function approveAllPending(Request $request, RegistrationApprovalService $approvalService)
    {
        $user = $request->user();
        $allowedEventIds = $this->allowedEventIds($user);
        $eventId = $request->integer('event_id');

        $pending = Registration::where('status', 'pending')
            ->when($user->isStaff(), fn ($q) => $q->whereIn('event_id', $allowedEventIds))
            ->when($eventId, fn ($q) => $q->where('event_id', $eventId))
            ->get();

        $approved = 0;
        $mailErrors = [];

        foreach ($pending as $reg) {
            try {
                $approvalService->approve($reg, $user, syncDelivery: true);
                $approved++;
            } catch (RuntimeException $e) {
                return back()->with('error', "Stopped after {$approved} approval(s): ".$e->getMessage());
            } catch (Throwable $e) {
                $approved++;
                $mailErrors[] = $e->getMessage();
            }
        }

        if (count($mailErrors) > 0) {
            return back()->with('error', "Approved {$approved} pending lead(s), but email failed: {$mailErrors[0]}");
        }

        return back()->with('success', "Approved {$approved} pending lead(s) and sent QR Pass emails.");
    }

    public function approve(Request $request, Registration $registration, RegistrationApprovalService $approvalService)
    {
        $this->authorizeLeadManage($request, $registration);

        try {
            $approvalService->approve($registration, $request->user(), syncDelivery: true);

            return back()->with('success', "{$registration->full_name} approved! Official QR Pass emailed to {$registration->email}.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            return back()->with('error', "{$registration->full_name} approved, but email sending failed: ".$e->getMessage());
        }
    }

    public function decline(Request $request, Registration $registration, RegistrationApprovalService $approvalService)
    {
        $this->authorizeLeadManage($request, $registration);
        $approvalService->decline($registration, $request->user(), $request->input('reason'));

        return back()->with('success', "{$registration->full_name} has been declined.");
    }

    public function revoke(Request $request, Registration $registration, RegistrationApprovalService $approvalService)
    {
        $this->authorizeLeadManage($request, $registration);
        $approvalService->revoke($registration, $request->user());

        return back()->with('success', "Pass for {$registration->full_name} revoked.");
    }

    public function resendPass(Request $request, Registration $registration)
    {
        $this->authorizeLeadManage($request, $registration);

        if ($registration->status !== 'approved') {
            return back()->with('error', 'Only approved visitors have a QR pass.');
        }

        try {
            SendApprovedQrInvitationJob::dispatchSync($registration->id);

            return back()->with('success', "QR Pass sent immediately to {$registration->email}!");
        } catch (Throwable $e) {
            return back()->with('error', 'Failed to send QR Pass email: '.$e->getMessage());
        }
    }

    public function destroy(Request $request, Registration $registration, QuotaService $quotaService)
    {
        if (! $request->user()->canDeleteLeadsFor($registration->event_id)) {
            abort(403, 'Only the organizer or authorized staff can delete leads.');
        }

        $name = $registration->full_name;
        $this->deleteRegistrationPermanently($registration, $quotaService, $request->user()->id);

        return back()->with('success', "Lead '{$name}' permanently deleted.");
    }

    public function bulkAction(
        Request $request,
        RegistrationApprovalService $approvalService,
        QuotaService $quotaService
    ) {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,decline,delete'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $user = $request->user();
        $items = Registration::whereIn('id', $validated['ids'])->get();

        if ($validated['action'] === 'delete') {
            $deleted = 0;
            foreach ($items as $item) {
                if (! $user->canDeleteLeadsFor($item->event_id)) {
                    abort(403, 'You do not have permission to delete one or more selected leads.');
                }
                $this->deleteRegistrationPermanently($item, $quotaService, $user->id);
                $deleted++;
            }

            return back()->with('success', "Permanently deleted {$deleted} lead(s).");
        }

        $processed = 0;
        $errors = [];
        $syncDelivery = $items->count() <= 3;

        foreach ($items as $item) {
            $this->authorizeLeadManage($request, $item);
            try {
                if ($validated['action'] === 'approve') {
                    $approvalService->approve($item, $user, syncDelivery: $syncDelivery);
                } else {
                    $approvalService->decline($item, $user);
                }
                $processed++;
            } catch (RuntimeException $e) {
                $errors[] = $e->getMessage();
                break;
            } catch (Throwable $e) {
                $errors[] = 'Email delivery warning: '.$e->getMessage();
            }
        }

        if (count($errors) > 0) {
            return back()->with('error', "Processed {$processed} items with notice: {$errors[0]}");
        }

        return back()->with('success', "Bulk action completed for {$processed} visitor(s).");
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $user = $request->user();
        $allowedEventIds = $this->allowedEventIds($user);
        if ($user->isStaff() && empty($allowedEventIds)) {
            abort(403);
        }

        $eventId = $request->integer('event_id');
        if ($user->isStaff() && $eventId && ! in_array($eventId, $allowedEventIds, true)) {
            abort(403);
        }

        $filter = $request->query('filter', 'no_show');

        $rows = Registration::with('event')
            ->when($user->isStaff(), fn ($q) => $q->whereIn('event_id', $allowedEventIds))
            ->when($eventId, fn ($q) => $q->where('event_id', $eventId))
            ->when($filter === 'no_show', fn ($q) => $q->where('status', 'approved')->whereNull('checked_in_at'))
            ->when($filter === 'checked_in', fn ($q) => $q->where('status', 'approved')->whereNotNull('checked_in_at'))
            ->when($filter === 'approved', fn ($q) => $q->where('status', 'approved'))
            ->orderBy('full_name')
            ->get();

        $filename = "visitors-{$filter}-".now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Reference ID', 'Event', 'Full Name', 'Email', 'Phone', 'Company', 'Designation', 'City', 'Category', 'Status', 'Attendance', 'Checked-In At']);

            foreach ($rows as $row) {
                $attendance = $row->status !== 'approved'
                    ? strtoupper($row->status)
                    : ($row->checked_in_at ? 'PRESENT' : 'NO-SHOW / ABSENT');

                fputcsv($out, [
                    $row->reference_code,
                    $row->event?->title,
                    $row->full_name,
                    $row->email,
                    $row->phone,
                    $row->company,
                    $row->designation,
                    $row->city,
                    $row->ticket_category,
                    strtoupper($row->status),
                    $attendance,
                    $row->checked_in_at?->format('Y-m-d H:i:s') ?? '',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function bulkFollowUpNoShow(Request $request)
    {
        $user = $request->user();
        $allowedEventIds = $this->allowedEventIds($user);
        if ($user->isStaff() && empty($allowedEventIds)) {
            abort(403);
        }

        $eventId = $request->integer('event_id');
        if ($user->isStaff() && $eventId && ! in_array($eventId, $allowedEventIds, true)) {
            abort(403);
        }

        $absentVisitors = Registration::where('status', 'approved')
            ->whereNull('checked_in_at')
            ->when($user->isStaff(), fn ($q) => $q->whereIn('event_id', $allowedEventIds))
            ->when($eventId, fn ($q) => $q->where('event_id', $eventId))
            ->get();

        $count = 0;
        $batch = now()->format('YmdHis');
        $syncDelivery = $absentVisitors->count() <= 5;

        foreach ($absentVisitors as $visitor) {
            if ($syncDelivery) {
                try {
                    SendEventReminderJob::dispatchSync(
                        $visitor->id,
                        'noshow_followup',
                        'We Missed You / Gate Still Open',
                        'Check-In Reminder — Your Event Pass Is Ready',
                        "followup_{$visitor->id}_{$batch}"
                    );
                } catch (Throwable) {
                    // Continue remaining recipients
                }
            } else {
                SendEventReminderJob::dispatch(
                    $visitor->id,
                    'noshow_followup',
                    'We Missed You / Gate Still Open',
                    'Check-In Reminder — Your Event Pass Is Ready',
                    "followup_{$visitor->id}_{$batch}"
                );
            }
            $count++;
        }

        return back()->with('success', "Follow-up reminder processed for {$count} not-arrived visitor(s).");
    }

    private function allowedEventIds($user): array
    {
        if ($user->isOrganizer()) {
            return Event::pluck('id')->all();
        }

        return EventTeamMember::withoutGlobalScope('organization')
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->where('role', 'event_manager')
                    ->orWhere('can_delete_leads', true);
            })
            ->pluck('event_id')
            ->all();
    }

    private function deletableEventIds($user, array $eventIds): array
    {
        if ($user->isOrganizer()) {
            return $eventIds;
        }

        return EventTeamMember::withoutGlobalScope('organization')
            ->where('user_id', $user->id)
            ->whereIn('event_id', $eventIds)
            ->where('is_active', true)
            ->where('can_delete_leads', true)
            ->pluck('event_id')
            ->all();
    }

    private function authorizeLeadManage(Request $request, Registration $registration): void
    {
        $user = $request->user();
        if ($user->isOrganizer()) {
            return;
        }

        $allowed = EventTeamMember::withoutGlobalScope('organization')
            ->where('user_id', $user->id)
            ->where('event_id', $registration->event_id)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->where('role', 'event_manager')
                    ->orWhere('can_delete_leads', true);
            })
            ->exists();

        abort_unless($allowed, 403, 'Unauthorized lead action.');
    }

    private function deleteRegistrationPermanently(Registration $registration, QuotaService $quotaService, int $actorId): void
    {
        $org = $registration->organization;
        $ref = $registration->reference_code;
        $email = $registration->email;

        if ($registration->qr_image_path) {
            Storage::disk('public')->delete($registration->qr_image_path);
        }
        if ($registration->photo_path) {
            Storage::disk('public')->delete($registration->photo_path);
        }

        DB::transaction(function () use ($registration, $org, $ref, $email, $actorId) {
            ScanLog::withoutGlobalScope('organization')
                ->where('registration_id', $registration->id)
                ->delete();

            EmailLog::where('registration_id', $registration->id)->delete();

            AuditLogger::log(
                'registration.deleted',
                $registration,
                ['reference_code' => $ref, 'email' => $email],
                $registration->organization_id,
                $actorId
            );

            $registration->delete();
        });

        if ($org) {
            $quotaService->syncUsedVisitors($org);
        }
    }
}
