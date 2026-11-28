<?php

namespace App\Http\Controllers\Scanner;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventTeamMember;
use App\Models\Registration;
use App\Models\ScanLog;
use App\Services\CheckInService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScannerController extends Controller
{
    public function home(Request $request)
    {
        $user = $request->user();

        if ($user->isOrganizer()) {
            $events = Event::where('organization_id', $user->organization?->id)->latest('id')->get();
            if ($events->count() === 1) {
                return redirect()->route('scanner.show', $events->first());
            }

            return view('scanner.select-event', compact('events'));
        }

        $assignments = EventTeamMember::withoutGlobalScope('organization')
            ->with('event')
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->get();

        if ($assignments->count() === 1 && $assignments->first()->event) {
            return redirect()->route('scanner.show', $assignments->first()->event);
        }

        $events = $assignments->pluck('event')->filter();

        return view('scanner.select-event', compact('events'));
    }

    public function show(Request $request, int $eventId)
    {
        $event = $this->authorizeScannerEvent($request, $eventId);
        $assignment = EventTeamMember::withoutGlobalScope('organization')
            ->where('event_id', $event->id)
            ->where('user_id', $request->user()->id)
            ->first();

        $assignedGate = $assignment?->assigned_gate ?? 'Main Gate';
        $gates = $event->gates ?: ['Main Gate', 'VIP Gate', 'Speaker Gate'];

        $stats = $this->computeStats($event);
        $recentLogs = ScanLog::withoutGlobalScope('organization')
            ->with(['registration', 'scanner'])
            ->where('event_id', $event->id)
            ->latest('scanned_at')
            ->limit(15)
            ->get();

        return view('scanner.index', compact('event', 'assignedGate', 'gates', 'stats', 'recentLogs'));
    }

    public function verify(Request $request, CheckInService $checkInService): JsonResponse
    {
        $validated = $request->validate([
            'event_id' => ['required', 'integer'],
            'token' => ['required', 'string', 'max:500'],
            'gate_name' => ['nullable', 'string', 'max:100'],
        ]);

        $event = $this->authorizeScannerEvent($request, (int) $validated['event_id']);
        $gateName = $validated['gate_name'] ?? 'Main Gate';

        $result = $checkInService->verifyAndCheckIn(
            $event,
            $validated['token'],
            $request->user(),
            $gateName,
            $request->ip(),
            $request->userAgent()
        );

        $result['stats'] = $this->computeStats($event);

        return response()->json($result);
    }

    public function stats(Request $request, int $eventId): JsonResponse
    {
        $event = $this->authorizeScannerEvent($request, $eventId);

        return response()->json([
            'stats' => $this->computeStats($event),
            'recent_logs' => ScanLog::withoutGlobalScope('organization')
                ->with(['registration:id,full_name,reference_code,company', 'scanner:id,name'])
                ->where('event_id', $event->id)
                ->latest('scanned_at')
                ->limit(10)
                ->get()
                ->map(fn (ScanLog $log) => [
                    'id' => $log->id,
                    'result' => $log->result,
                    'message' => $log->message,
                    'gate_name' => $log->gate_name,
                    'visitor_name' => $log->registration?->full_name ?? 'Unknown',
                    'reference_code' => $log->registration?->reference_code ?? 'N/A',
                    'scanner_name' => $log->scanner?->name ?? 'System',
                    'scanned_at' => $log->scanned_at->format('h:i:s A'),
                ]),
        ]);
    }

    public function search(Request $request, int $eventId): JsonResponse
    {
        $event = $this->authorizeScannerEvent($request, $eventId);
        $q = trim((string) $request->query('q', ''));

        if (strlen($q) < 2) {
            return response()->json(['visitors' => []]);
        }

        $visitors = Registration::withoutGlobalScope('organization')
            ->where('event_id', $event->id)
            ->where(function ($query) use ($q) {
                $query->where('full_name', 'like', "%{$q}%")
                    ->orWhere('reference_code', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            })
            ->limit(15)
            ->get()
            ->map(fn (Registration $r) => [
                'id' => $r->id,
                'reference_code' => $r->reference_code,
                'full_name' => $r->full_name,
                'email' => $r->email,
                'phone' => $r->phone,
                'company' => $r->company,
                'ticket_category' => $r->ticket_category,
                'status' => $r->status,
                'checked_in_at' => $r->checked_in_at?->format('h:i A'),
            ]);

        return response()->json(['visitors' => $visitors]);
    }

    public function manualCheckIn(Request $request, int $eventId, CheckInService $checkInService): JsonResponse
    {
        $event = $this->authorizeScannerEvent($request, $eventId);
        $validated = $request->validate([
            'registration_id' => ['required', 'integer'],
            'reason' => ['required', 'string', 'min:3', 'max:250'],
            'gate_name' => ['nullable', 'string', 'max:100'],
        ]);

        $registration = Registration::withoutGlobalScope('organization')
            ->where('event_id', $event->id)
            ->findOrFail($validated['registration_id']);

        $result = $checkInService->manualCheckIn(
            $event,
            $registration,
            $request->user(),
            $validated['reason'],
            $validated['gate_name'] ?? 'Main Gate',
            $request->ip(),
            $request->userAgent()
        );

        $result['stats'] = $this->computeStats($event);

        return response()->json($result);
    }

    private function authorizeScannerEvent(Request $request, int $eventId): Event
    {
        $user = $request->user();
        $event = Event::withoutGlobalScope('organization')->findOrFail($eventId);

        if ($user->isSuperAdmin()) {
            return $event;
        }

        if ($user->isOrganizer() && $user->organization?->id === $event->organization_id) {
            return $event;
        }

        if ($user->isStaff()) {
            $assigned = EventTeamMember::withoutGlobalScope('organization')
                ->where('event_id', $event->id)
                ->where('user_id', $user->id)
                ->where('is_active', true)
                ->exists();

            if ($assigned) {
                return $event;
            }
        }

        abort(403, 'You are not assigned to scan tickets for this event.');
    }

    private function computeStats(Event $event): array
    {
        $approved = Registration::withoutGlobalScope('organization')
            ->where('event_id', $event->id)
            ->where('status', 'approved')
            ->count();

        $checkedIn = Registration::withoutGlobalScope('organization')
            ->where('event_id', $event->id)
            ->where('status', 'approved')
            ->whereNotNull('checked_in_at')
            ->count();

        return [
            'approved' => $approved,
            'checked_in' => $checkedIn,
            'remaining' => max(0, $approved - $checkedIn),
            'rate' => $approved > 0 ? round(($checkedIn / $approved) * 100, 1) : 0,
        ];
    }
}
