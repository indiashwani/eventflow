@extends('layouts.dashboard')

@section('page_title', 'Leads, Approvals & Live No-Show Report')

@section('content')
<!-- Approval Mode Status Banner -->
<div class="border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 {{ ($approvalMode ?? 'auto') === 'auto' ? 'bg-emerald-50 text-emerald-950' : 'bg-amber-50 text-amber-950' }}">
    <div class="text-xs sm:text-sm font-semibold">
        @if(($approvalMode ?? 'auto') === 'auto')
            <strong class="font-black uppercase">Auto Approve Mode is ACTIVE:</strong> All new visitor registrations are approved automatically and receive their QR Pass email immediately.
        @else
            <strong class="font-black uppercase">Manual Approve Mode is ACTIVE:</strong> New visitor registrations stay Pending until you click Approve.
        @endif
        <a href="{{ route('organizer.settings') }}" class="underline font-black ml-2">Change in Branding &amp; Settings</a>
    </div>
    @if($counts['pending'] > 0)
        <form method="POST" action="{{ route('organizer.leads.approve-all') }}">
            @csrf
            <input type="hidden" name="event_id" value="{{ $selectedEventId }}">
            <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-xs font-black uppercase">
                Approve All Pending ({{ $counts['pending'] }}) &amp; Send QR
            </button>
        </form>
    @endif
</div>

<!-- Event Filter + Live Attendance Summary -->
<div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-5 space-y-4">
    <form method="GET" action="{{ route('organizer.leads.index') }}" class="flex flex-wrap items-center gap-3">
        <select name="event_id" onchange="this.form.submit()" class="border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-bold">
            <option value="">All Events</option>
            @foreach($events as $ev)
                <option value="{{ $ev->id }}" {{ (int)$selectedEventId === $ev->id ? 'selected' : '' }}>{{ $ev->title }}</option>
            @endforeach
        </select>
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search name, email, phone, EVT-..." class="flex-1 min-w-[200px] border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white">
        <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-indigo-600 text-white border-2 border-slate-900 text-xs font-black uppercase tracking-wider">Filter</button>
    </form>

    <!-- Live Counters -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 text-center">
        <a href="{{ route('organizer.leads.index', ['event_id' => $selectedEventId, 'tab' => 'all']) }}" class="p-3 border-2 border-slate-900 {{ $tab === 'all' ? 'bg-indigo-600 text-white shadow-[3px_3px_0px_0px_#0f172a]' : 'bg-white hover:bg-slate-50' }}">
            <p class="text-2xl font-black">{{ $counts['all'] }}</p><p class="text-[10px] font-black uppercase">Total Registered</p>
        </a>
        <a href="{{ route('organizer.leads.index', ['event_id' => $selectedEventId, 'tab' => 'pending']) }}" class="p-3 border-2 border-slate-900 {{ $tab === 'pending' ? 'bg-amber-400 text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]' : 'bg-amber-50 hover:bg-amber-100' }}">
            <p class="text-2xl font-black">{{ $counts['pending'] }}</p><p class="text-[10px] font-black uppercase">Pending</p>
        </a>
        <a href="{{ route('organizer.leads.index', ['event_id' => $selectedEventId, 'tab' => 'approved']) }}" class="p-3 border-2 border-slate-900 {{ $tab === 'approved' ? 'bg-indigo-600 text-white shadow-[3px_3px_0px_0px_#0f172a]' : 'bg-indigo-50 hover:bg-indigo-100' }}">
            <p class="text-2xl font-black">{{ $counts['approved'] }}</p><p class="text-[10px] font-black uppercase">Approved</p>
        </a>
        <a href="{{ route('organizer.leads.index', ['event_id' => $selectedEventId, 'tab' => 'checked_in']) }}" class="p-3 border-2 border-slate-900 {{ $tab === 'checked_in' ? 'bg-emerald-600 text-white shadow-[3px_3px_0px_0px_#0f172a]' : 'bg-emerald-50 hover:bg-emerald-100' }}">
            <p class="text-2xl font-black">{{ $counts['checked_in'] }}</p><p class="text-[10px] font-black uppercase">Present</p>
        </a>
        <a href="{{ route('organizer.leads.index', ['event_id' => $selectedEventId, 'tab' => 'no_show']) }}" class="p-3 border-2 border-slate-900 {{ $tab === 'no_show' ? 'bg-rose-600 text-white shadow-[3px_3px_0px_0px_#0f172a]' : 'bg-rose-50 hover:bg-rose-100' }}">
            <p class="text-2xl font-black">{{ $counts['no_show'] }}</p><p class="text-[10px] font-black uppercase">No-Show</p>
        </a>
        <a href="{{ route('organizer.leads.index', ['event_id' => $selectedEventId, 'tab' => 'declined']) }}" class="p-3 border-2 border-slate-900 {{ $tab === 'declined' ? 'bg-slate-900 text-white shadow-[3px_3px_0px_0px_#4f46e5]' : 'bg-slate-100 hover:bg-slate-200' }}">
            <p class="text-2xl font-black">{{ $counts['declined'] }}</p><p class="text-[10px] font-black uppercase">Declined</p>
        </a>
    </div>

    @if($tab === 'no_show' || $counts['no_show'] > 0)
        <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t-2 border-slate-200">
            <p class="text-xs font-black uppercase text-rose-700">
                No-Show Analytics: {{ $counts['approved'] }} Approved &rarr; {{ $counts['checked_in'] }} Present vs. {{ $counts['no_show'] }} Absent
            </p>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('organizer.leads.export', ['event_id' => $selectedEventId, 'filter' => 'no_show']) }}" class="px-3.5 py-2 bg-slate-900 text-white border-2 border-slate-900 text-xs font-black uppercase">
                    Download Absent CSV
                </a>
                <a href="{{ route('organizer.leads.export', ['event_id' => $selectedEventId, 'filter' => 'all']) }}" class="px-3.5 py-2 bg-white text-slate-900 border-2 border-slate-900 text-xs font-black uppercase">
                    Export All CSV
                </a>
                <form method="POST" action="{{ route('organizer.leads.followup') }}" class="inline">
                    @csrf
                    <input type="hidden" name="event_id" value="{{ $selectedEventId }}">
                    <button type="submit" class="px-3.5 py-2 bg-indigo-600 text-white border-2 border-slate-900 text-xs font-black uppercase">
                        Bulk Follow-Up ({{ $counts['no_show'] }})
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>

<!-- Bulk Action + Table -->
<div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] overflow-hidden" x-data="{ selected: [] }">
    <form id="bulk-form" method="POST" action="{{ route('organizer.leads.bulk') }}" class="px-5 py-3 bg-slate-900 text-white border-b-2 border-slate-900 flex flex-wrap items-center justify-between gap-3">
        @csrf
        <div class="flex items-center gap-2 text-xs">
            <span class="font-black uppercase tracking-wider" x-text="selected.length + ' selected'"></span>
            <template x-for="id in selected" :key="id"><input type="hidden" name="ids[]" :value="id"></template>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="submit" name="action" value="approve" :disabled="selected.length === 0" class="px-3 py-1.5 bg-emerald-600 disabled:opacity-40 text-white border border-white text-[11px] font-black uppercase">Bulk Approve &amp; QR</button>
            <button type="submit" name="action" value="decline" :disabled="selected.length === 0" class="px-3 py-1.5 bg-amber-500 disabled:opacity-40 text-slate-950 border border-white text-[11px] font-black uppercase">Bulk Decline</button>
            @if(count($deletableEventIds) > 0)
                <button type="submit" name="action" value="delete" :disabled="selected.length === 0" onclick="return confirm('Permanently delete selected leads? This cannot be undone.')" class="px-3 py-1.5 bg-rose-600 disabled:opacity-40 text-white border border-white text-[11px] font-black uppercase">Bulk Delete</button>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-100 border-b-2 border-slate-900 text-[11px] font-black uppercase text-slate-700">
                <tr>
                    <th class="px-4 py-3 w-8"></th>
                    <th class="px-4 py-3">Visitor &amp; Ref ID</th>
                    <th class="px-4 py-3">Contact &amp; Company</th>
                    <th class="px-4 py-3">Status &amp; Mail</th>
                    <th class="px-4 py-3">Gate Attendance</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y-2 divide-slate-200">
                @forelse($registrations as $reg)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <input type="checkbox" value="{{ $reg->id }}" x-model="selected" class="w-4 h-4 border-2 border-slate-900">
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-black text-slate-900">{{ $reg->full_name }}</p>
                            <p class="text-xs font-mono font-bold text-indigo-700">{{ $reg->reference_code }} &bull; {{ $reg->ticket_category }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <p class="font-bold text-slate-800">{{ $reg->email }}</p>
                            <p class="text-slate-600">{{ $reg->phone }} @if($reg->company)&bull; {{ $reg->company }}@endif</p>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $badge = match($reg->status) {
                                    'approved' => 'bg-emerald-100 text-emerald-900',
                                    'declined' => 'bg-rose-100 text-rose-900',
                                    'cancelled' => 'bg-slate-200 text-slate-800',
                                    default => 'bg-amber-100 text-amber-900',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 border border-slate-900 text-[10px] font-black uppercase {{ $badge }}">{{ $reg->status }}</span>
                            @if($reg->latestEmailLog)
                                <p class="mt-1 text-[10px] font-bold {{ $reg->latestEmailLog->status === 'sent' ? 'text-emerald-700' : ($reg->latestEmailLog->status === 'failed' ? 'text-rose-700' : 'text-slate-500') }}"
                                   title="{{ $reg->latestEmailLog->error_message }}">
                                    Mail: {{ strtoupper($reg->latestEmailLog->status) }}
                                    @if($reg->latestEmailLog->status === 'failed' && $reg->latestEmailLog->error_message)
                                        — {{ \Illuminate\Support\Str::limit($reg->latestEmailLog->error_message, 40) }}
                                    @endif
                                </p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs">
                            @if($reg->status === 'approved')
                                @if($reg->checked_in_at)
                                    <span class="px-2.5 py-1 bg-emerald-600 text-white border border-slate-900 text-[10px] font-black uppercase">PRESENT ({{ $reg->checked_in_at->format('h:i A') }})</span>
                                @else
                                    <span class="px-2.5 py-1 bg-rose-100 text-rose-800 border border-slate-900 text-[10px] font-black uppercase">NOT ARRIVED</span>
                                @endif
                            @else
                                <span class="text-slate-400 font-bold">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                            @if($reg->status === 'pending')
                                <form method="POST" action="{{ route('organizer.leads.approve', $reg) }}" class="inline">
                                    @csrf
                                    <button class="px-2.5 py-1 bg-emerald-600 text-white border border-slate-900 text-[11px] font-black uppercase hover:bg-emerald-700">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('organizer.leads.decline', $reg) }}" class="inline">
                                    @csrf
                                    <button class="px-2.5 py-1 bg-amber-400 text-slate-950 border border-slate-900 text-[11px] font-black uppercase hover:bg-amber-500">Decline</button>
                                </form>
                            @elseif($reg->status === 'approved')
                                <form method="POST" action="{{ route('organizer.leads.resend', $reg) }}" class="inline">
                                    @csrf
                                    <button class="px-2.5 py-1 bg-indigo-600 text-white border border-slate-900 text-[11px] font-black uppercase hover:bg-indigo-700">Resend QR</button>
                                </form>
                                <form method="POST" action="{{ route('organizer.leads.revoke', $reg) }}" class="inline">
                                    @csrf
                                    <button class="px-2.5 py-1 bg-slate-100 text-slate-800 border border-slate-900 text-[11px] font-black uppercase hover:bg-slate-200">Revoke</button>
                                </form>
                            @endif

                            @if(in_array($reg->event_id, $deletableEventIds, true))
                                <form method="POST" action="{{ route('organizer.leads.destroy', $reg) }}" class="inline" onsubmit="return confirm('Delete lead {{ addslashes($reg->full_name) }} permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 bg-rose-600 text-white border border-slate-900 text-[11px] font-black uppercase hover:bg-rose-700">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center font-bold text-slate-500">No registrations match this filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t-2 border-slate-200">{{ $registrations->links() }}</div>
</div>
@endsection
