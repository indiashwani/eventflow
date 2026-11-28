@extends('layouts.dashboard')

@section('page_title', 'Event Team & Gate Scanner Staff')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6">
        <h2 class="text-lg font-black uppercase text-slate-900">Add Gate Scanner Staff</h2>
        <p class="text-xs font-semibold text-slate-600 mt-1 pb-4 border-b-2 border-slate-200">Plan limit: up to <strong>{{ $maxTeamMembers }}</strong> active team members per event. Staff can also edit their account at <code>/staff/profile</code>.</p>

        <form method="POST" action="{{ route('organizer.team.store') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Assign to Event</label>
                <select name="event_id" required class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2.5 text-sm font-semibold">
                    @foreach($events as $event)
                        <option value="{{ $event->id }}">{{ $event->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Staff Name</label>
                <input type="text" name="name" required class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Email</label>
                    <input type="email" name="email" required class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Password</label>
                    <input type="password" name="password" required minlength="6" class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2 text-sm font-semibold">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Role</label>
                    <select name="role" class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2 text-sm font-semibold">
                        <option value="checkin_staff">Check-in Staff (Scanner Only)</option>
                        <option value="event_manager">Event Manager</option>
                        <option value="viewer">Viewer</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Assigned Gate</label>
                    <input type="text" name="assigned_gate" value="Gate 1" required class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2 text-sm font-semibold">
                </div>
            </div>
            <label class="flex items-start gap-2.5 border-2 border-slate-900 bg-rose-50 p-3 text-xs text-rose-950 cursor-pointer">
                <input type="checkbox" name="can_delete_leads" value="1" class="mt-0.5 w-4 h-4 border-2 border-slate-900 text-rose-600">
                <span>
                    <strong class="block font-black uppercase">Allow Deleting Leads</strong>
                    Grant permission to delete leads on the Leads page for this event. (Unchecked by default — only Organizer can delete unless granted.)
                </span>
            </label>
            <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] font-black text-xs uppercase tracking-wider">Create Scanner Credentials</button>
        </form>
    </div>

    <div class="lg:col-span-7 bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] overflow-hidden">
        <div class="px-5 py-4 bg-slate-900 text-white border-b-2 border-slate-900 flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-black uppercase tracking-wider text-xs">Assigned Gate Staff</h2>
            <a href="{{ route('scanner.login') }}" target="_blank" class="text-xs font-black uppercase text-emerald-400 hover:underline">Scanner Login (/scanner/login) &nearr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 border-b-2 border-slate-900 text-[11px] font-black uppercase text-slate-700">
                    <tr><th class="px-4 py-3">Member</th><th class="px-4 py-3">Event &amp; Gate</th><th class="px-4 py-3">Lead Delete</th><th class="px-4 py-3">PIN</th><th class="px-4 py-3 text-right">Actions</th></tr>
                </thead>
                <tbody class="divide-y-2 divide-slate-200">
                    @forelse($members as $member)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <p class="font-black text-slate-900">{{ $member->user?->name }}</p>
                                <p class="text-xs font-semibold text-slate-500">{{ $member->user?->email }}</p>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <p class="font-bold">{{ $member->event?->title }}</p>
                                <p class="text-slate-600">{{ $member->assigned_gate }} &bull; {{ $member->role }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('organizer.team.toggle-delete', $member) }}">
                                    @csrf
                                    <button class="px-2.5 py-1 border border-slate-900 text-[10px] font-black uppercase {{ $member->can_delete_leads ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $member->can_delete_leads ? 'Allowed' : 'No Access' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 font-mono font-black text-indigo-700">{{ $member->access_pin }}</td>
                            <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                                <form method="POST" action="{{ route('organizer.team.toggle', $member) }}" class="inline">
                                    @csrf
                                    <button class="px-2.5 py-1 border border-slate-900 text-[10px] font-black uppercase {{ $member->is_active ? 'bg-amber-400 text-slate-950' : 'bg-emerald-600 text-white' }}">
                                        {{ $member->is_active ? 'Disable' : 'Enable' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('organizer.team.destroy', $member) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="px-2.5 py-1 bg-rose-600 text-white border border-slate-900 text-[10px] font-black uppercase">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center font-bold text-slate-500">No gate team members assigned yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
