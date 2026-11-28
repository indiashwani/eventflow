<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventTeamMember;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\QuotaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeamController extends Controller
{
    public function index(Request $request, QuotaService $quotaService)
    {
        $organization = $request->user()->organization;
        $events = Event::latest('id')->get();
        $members = EventTeamMember::with(['user', 'event'])->latest('id')->get();
        $maxTeamMembers = $quotaService->maxTeamMembersFor($organization);

        return view('organizer.team.index', compact('events', 'members', 'maxTeamMembers', 'organization'));
    }

    public function store(Request $request, QuotaService $quotaService)
    {
        $organization = $request->user()->organization;

        $validated = $request->validate([
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:25'],
            'role' => ['required', 'in:event_manager,checkin_staff,viewer'],
            'assigned_gate' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $event = Event::findOrFail($validated['event_id']);
        if (! $quotaService->canAddTeamMember($organization, $event)) {
            $max = $quotaService->maxTeamMembersFor($organization);
            return back()->with('error', "Your active plan allows up to {$max} team members per event.");
        }

        $pin = (string) random_int(100000, 999999);

        DB::transaction(function () use ($validated, $organization, $event, $pin, $request) {
            $user = User::where('email', strtolower($validated['email']))->first();
            if (! $user) {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => strtolower($validated['email']),
                    'phone' => $validated['phone'] ?? null,
                    'role' => 'staff',
                    'is_active' => true,
                    'email_verified_at' => now(),
                    'password' => $validated['password'],
                ]);
            }

            $member = EventTeamMember::updateOrCreate(
                [
                    'event_id' => $event->id,
                    'user_id' => $user->id,
                ],
                [
                    'organization_id' => $organization->id,
                    'role' => $validated['role'],
                    'assigned_gate' => $validated['assigned_gate'],
                    'access_pin' => $pin,
                    'can_delete_leads' => $request->boolean('can_delete_leads'),
                    'is_active' => true,
                    'assigned_by' => $request->user()->id,
                ]
            );

            AuditLogger::log('team.member_added', $member, [
                'event_id' => $event->id,
                'role' => $validated['role'],
                'can_delete_leads' => $member->can_delete_leads,
            ], $organization->id);
        });

        return back()->with('success', "Gate staff added! Scanner Access PIN: {$pin} (also login via /scanner/login).");
    }

    public function toggle(EventTeamMember $member)
    {
        $member->update(['is_active' => ! $member->is_active]);
        AuditLogger::log('team.member_toggled', $member, ['is_active' => $member->is_active]);

        return back()->with('success', 'Team member access updated.');
    }

    public function toggleDeletePermission(EventTeamMember $member)
    {
        $member->update(['can_delete_leads' => ! $member->can_delete_leads]);
        AuditLogger::log('team.member_delete_permission_toggled', $member, ['can_delete_leads' => $member->can_delete_leads]);

        return back()->with('success', $member->can_delete_leads
            ? "Lead delete access granted to {$member->user?->name}."
            : "Lead delete access revoked from {$member->user?->name}.");
    }

    public function destroy(EventTeamMember $member)
    {
        AuditLogger::log('team.member_removed', $member, ['user_id' => $member->user_id]);
        $member->delete();

        return back()->with('success', 'Team member removed and scanner access revoked immediately.');
    }
}
