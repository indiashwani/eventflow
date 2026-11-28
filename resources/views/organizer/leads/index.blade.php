@extends('layouts.dashboard')

@section('page_title', 'Leads, Approvals & Live No-Show Report')

@section('content')
<!-- Approval Mode Status Banner -->
<div class="rounded-2xl border px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 {{ ($approvalMode ?? 'auto') === 'auto' ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-amber-50 border-amber-200 text-amber-900' }}">
    <div class="text-xs sm:text-sm">
        @if(($approvalMode ?? 'auto') === 'auto')
            <strong>Auto Approve Mode is ACTIVE:</strong> All new visitor registrations are approved automatically and receive their QR Pass email immediately.
        @else
            <strong>Manual Approve Mode is ACTIVE:</strong> New visitor registrations stay Pending until you click Approve.
        @endif
        <a href="{{ route('organizer.settings') }}" class="underline font-bold ml-2">Change in Branding &amp; Settings</a>
    </div>
    @if($counts['pending'] > 0)
        <form method="POST" action="{{ route('organizer.leads.approve-all') }}">
            @csrf
            <input type="hidden" name="event_id" value="{{ $selectedEventId }}">
            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm">
                Approve All Pending ({{ $counts['pending'] }}) &amp; Send QR
            </button>
        </form>
    @endif
</div>

<!-- Event Filter + Live Attendance Summary -->
<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
    <form method="GET" action="{{ route('organizer.leads.index') }}" class="flex flex-wrap items-center gap-3">
        <select name="event_id" onchange="this.form.submit()" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-semibold">
            <option value="">All Events</option>
            @foreach($events as $ev)
                <option value="{{ $ev->id }}" {{ (int)$selectedEventId === $ev->id ? 'selected' : '' }}>{{ $ev->title }}</option>
            @endforeach
        </select>
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search name, email, phone, EVT-..." class="flex-1 min-w-[220px] rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-bold">Filter</button>
    </form>

    <!-- Live Counters -->
    <div class="grid grid-cols-2 sm:grid-cols-6 gap-3 text-center">
        <a href="{{ route('organizer.leads.index', ['event_id' => $selectedEventId, 'tab' => 'all']) }}" class="p-3 rounded-xl border {{ $tab === 'all' ? 'border-indigo-600 bg-indigo-50' : 'border-slate-200' }}">
            <p class="text-xl font-black">{{ $counts['all'] }}</p><p class="text-[11px] font-semibold text-slate-600">Total Registered</p>
        </a>
        <a href="{{ route('organizer.leads.index', ['event_id' => $selectedEventId, 'tab' => 'pending']) }}" class="p-3 rounded-xl border {{ $tab === 'pending' ? 'border-amber-600 bg-amber-50' : 'border-slate-200' }}">
            <p class="text-xl font-black text-amber-700">{{ $counts['pending'] }}</p><p class="text-[11px] font-semibold text-amber-700">Pending</p>
        </a>
        <a href="{{ route('organizer.leads.index', ['event_id' => $selectedEventId, 'tab' => 'approved']) }}" class="p-3 rounded-xl border {{ $tab === 'approved' ? 'border-indigo-600 bg-indigo-50' : 'border-slate-200' }}">
            <p class="text-xl font-black text-indigo-700">{{ $counts['approved'] }}</p><p class="text-[11px] font-semibold text-indigo-700">Approved</p>
        </a>
        <a href="{{ route('organizer.leads.index', ['event_id' => $selectedEventId, 'tab' => 'checked_in']) }}" class="p-3 rounded-xl border {{ $tab === 'checked_in' ? 'border-emerald-600 bg-emerald-50' : 'border-slate-200' }}">
            <p class="text-xl font-black text-emerald-700">{{ $counts['checked_in'] }}</p><p class="text-[11px] font-semibold text-emerald-700">Checked-In (Present)</p>
        </a>
        <a href="{{ route('organizer.leads.index', ['event_id' => $selectedEventId, 'tab' => 'no_show']) }}" class="p-3 rounded-xl border {{ $tab === 'no_show' ? 'border-rose-600 bg-rose-50' : 'border-rose-200 bg-rose-50/40' }}">
            <p class="text-xl font-black text-rose-700">{{ $counts['no_show'] }}</p><p class="text-[11px] font-bold text-rose-700">Not Arrived (No-Show)</p>
        </a>
        <a href="{{ route('organizer.leads.index', ['event_id' => $selectedEventId, 'tab' => 'declined']) }}" class="p-3 rounded-xl border {{ $tab === 'declined' ? 'border-slate-600 bg-slate-100' : 'border-slate-200' }}">
            <p class="text-xl font-black text-slate-600">{{ $counts['declined'] }}</p><p class="text-[11px] font-semibold text-slate-500">Declined</p>
        </a>
    </div>

    @if($tab === 'no_show' || $counts['no_show'] > 0)
        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
            <p class="text-xs font-semibold text-rose-700">
                No-Show Analytics: {{ $counts['approved'] }} Approved &rarr; {{ $counts['checked_in'] }} Present vs. {{ $counts['no_show'] }} Absent / Not Arrived
            </p>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('organizer.leads.export', ['event_id' => $selectedEventId, 'filter' => 'no_show']) }}" class="px-3.5 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold">
                    Download Absent List (CSV)
                </a>
                <a href="{{ route('organizer.leads.export', ['event_id' => $selectedEventId, 'filter' => 'all']) }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-800 text-xs font-bold">
                    Export All CSV
                </a>
                <form method="POST" action="{{ route('organizer.leads.followup') }}" class="inline">
                    @csrf
                    <input type="hidden" name="event_id" value="{{ $selectedEventId }}">
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-indigo-600 text-white text-xs font-bold">
                        Bulk Follow-Up Email ({{ $counts['no_show'] }})
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>

<!-- Bulk Action + Table -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" x-data="{ selected: [] }">
    <form id="bulk-form" method="POST" action="{{ route('organizer.leads.bulk') }}" class="px-5 py-3 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
        @csrf
        <div class="flex items-center gap-2 text-xs">
            <span class="font-bold text-slate-600" x-text="selected.length + ' selected'"></span>
            <template x-for="id in selected" :key="id"><input type="hidden" name="ids[]" :value="id"></template>
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" name="action" value="approve" :disabled="selected.length === 0" class="px-3 py-1.5 rounded-lg bg-emerald-600 disabled:opacity-40 text-white text-xs font-bold">Bulk Approve &amp; Send QR</button>
            <button type="submit" name="action" value="decline" :disabled="selected.length === 0" class="px-3 py-1.5 rounded-lg bg-amber-600 disabled:opacity-40 text-white text-xs font-bold">Bulk Decline</button>
            @if(count($deletableEventIds) > 0)
                <button type="submit" name="action" value="delete" :disabled="selected.length === 0" onclick="return confirm('Permanently delete selected leads? This cannot be undone.')" class="px-3 py-1.5 rounded-lg bg-rose-600 disabled:opacity-40 text-white text-xs font-bold">Bulk Delete</button>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 w-8"></th>
                    <th class="px-4 py-3">Visitor &amp; Ref ID</th>
                    <th class="px-4 py-3">Contact &amp; Company</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Gate Attendance</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($registrations as $reg)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <input type="checkbox" value="{{ $reg->id }}" x-model="selected" class="rounded border-slate-300">
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-bold text-slate-900">{{ $reg->full_name }}</p>
                            <p class="text-xs font-mono text-slate-500">{{ $reg->reference_code }} &bull; {{ $reg->ticket_category }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <p class="text-slate-800">{{ $reg->email }}</p>
                            <p class="text-slate-500">{{ $reg->phone }} @if($reg->company)&bull; {{ $reg->company }}@endif</p>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $badge = match($reg->status) {
                                    'approved' => 'bg-emerald-100 text-emerald-800',
                                    'declined' => 'bg-rose-100 text-rose-800',
                                    'cancelled' => 'bg-slate-200 text-slate-700',
                                    default => 'bg-amber-100 text-amber-800',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $badge }}">{{ strtoupper($reg->status) }}</span>
                            @if($reg->latestEmailLog)
                                <p class="mt-1 text-[10px] {{ $reg->latestEmailLog->status === 'sent' ? 'text-emerald-700' : ($reg->latestEmailLog->status === 'failed' ? 'text-rose-700 font-semibold' : 'text-slate-400') }}"
                                   title="{{ $reg->latestEmailLog->error_message }}">
                                    Mail: {{ strtoupper($reg->latestEmailLog->status) }}
                                    @if($reg->latestEmailLog->status === 'failed' && $reg->latestEmailLog->error_message)
                                        — {{ \Illuminate\Support\Str::limit($reg->latestEmailLog->error_message, 45) }}
                                    @endif
                                </p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs">
                            @if($reg->status === 'approved')
                                @if($reg->checked_in_at)
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-600 text-white font-bold">PRESENT ({{ $reg->checked_in_at->format('h:i A') }})</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 font-bold">NOT ARRIVED</span>
                                @endif
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                            @if($reg->status === 'pending')
                                <form method="POST" action="{{ route('organizer.leads.approve', $reg) }}" class="inline">
                                    @csrf
                                    <button class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('organizer.leads.decline', $reg) }}" class="inline">
                                    @csrf
                                    <button class="px-2.5 py-1 rounded-lg bg-amber-600 text-white text-xs font-bold hover:bg-amber-700">Decline</button>
                                </form>
                            @elseif($reg->status === 'approved')
                                <form method="POST" action="{{ route('organizer.leads.resend', $reg) }}" class="inline">
                                    @csrf
                                    <button class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold hover:bg-indigo-100">Resend QR</button>
                                </form>
                                <form method="POST" action="{{ route('organizer.leads.revoke', $reg) }}" class="inline">
                                    @csrf
                                    <button class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold hover:bg-slate-200">Revoke</button>
                                </form>
                            @endif

                            @if(in_array($reg->event_id, $deletableEventIds, true))
                                <form method="POST" action="{{ route('organizer.leads.destroy', $reg) }}" class="inline" onsubmit="return confirm('Delete lead {{ addslashes($reg->full_name) }} permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-100 text-rose-700 text-xs font-bold hover:bg-rose-200">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">No registrations match this filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-100">{{ $registrations->links() }}</div>
</div>
@endsection
