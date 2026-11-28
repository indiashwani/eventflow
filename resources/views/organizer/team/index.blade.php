@extends('layouts.dashboard')

@section('page_title', 'Event Team & Gate Scanner Staff')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="font-extrabold text-slate-900">Add Gate Scanner Staff</h2>
        <p class="text-xs text-slate-500 mt-1">Plan limit: up to <strong>{{ $maxTeamMembers }}</strong> active team members per event. Staff only see the Mobile QR Scanner.</p>

        <form method="POST" action="{{ route('organizer.team.store') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Assign to Event</label>
                <select name="event_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    @foreach($events as $event)
                        <option value="{{ $event->id }}">{{ $event->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Staff Name</label>
                <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" required minlength="6" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Role</label>
                    <select name="role" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="checkin_staff">Check-in Staff (Scanner Only)</option>
                        <option value="event_manager">Event Manager</option>
                        <option value="viewer">Viewer</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Assigned Gate</label>
                    <input type="text" name="assigned_gate" value="Gate 1" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <label class="flex items-start gap-2.5 rounded-xl bg-rose-50 border border-rose-200 p-3 text-xs text-rose-900 cursor-pointer">
                <input type="checkbox" name="can_delete_leads" value="1" class="mt-0.5 rounded border-rose-300 text-rose-600">
                <span>
                    <strong class="block">Allow Deleting Leads</strong>
                    Grant this member permission to delete leads on the Leads page for this event. (Unchecked by default — only Organizer can delete unless granted.)
                </span>
            </label>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm">Create Scanner Credentials</button>
        </form>
    </div>

    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-extrabold text-slate-900">Assigned Gate Staff</h2>
            <a href="{{ route('scanner.login') }}" target="_blank" class="text-xs font-bold text-emerald-600 hover:underline">Scanner Login URL (/scanner/login)</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr><th class="px-4 py-3">Member</th><th class="px-4 py-3">Event &amp; Gate</th><th class="px-4 py-3">Lead Delete</th><th class="px-4 py-3">PIN</th><th class="px-4 py-3 text-right">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($members as $member)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-bold text-slate-900">{{ $member->user?->name }}</p>
                                <p class="text-xs text-slate-500">{{ $member->user?->email }}</p>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <p class="font-semibold">{{ $member->event?->title }}</p>
                                <p class="text-slate-500">{{ $member->assigned_gate }} &bull; {{ $member->role }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('organizer.team.toggle-delete', $member) }}">
                                    @csrf
                                    <button class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $member->can_delete_leads ? 'bg-rose-100 text-rose-800 border border-rose-200' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $member->can_delete_leads ? 'Allowed' : 'No Access' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 font-mono font-bold text-indigo-700">{{ $member->access_pin }}</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <form method="POST" action="{{ route('organizer.team.toggle', $member) }}" class="inline">
                                    @csrf
                                    <button class="px-2.5 py-1 rounded text-xs font-bold {{ $member->is_active ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                        {{ $member->is_active ? 'Disable' : 'Enable' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('organizer.team.destroy', $member) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs font-bold">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No gate team members assigned yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
