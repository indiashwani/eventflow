@extends('layouts.dashboard')

@section('page_title', 'Organizer Overview')

@section('content')
<!-- Top Quota Meter -->
<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div class="space-y-1">
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Active Plan:</span>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $subscription?->is_trial ? 'bg-amber-100 text-amber-800' : 'bg-indigo-100 text-indigo-800' }}">
                {{ $subscription ? $subscription->plan->name : 'No Active Plan' }}
            </span>
            @if($subscription?->is_trial)
                <span class="text-xs font-semibold text-rose-600">Auto-purges on {{ $subscription->effectiveEndDate()?->format('d M Y, h:i A') }}</span>
            @endif
        </div>
        <p class="text-sm font-bold text-slate-900">
            Used: <span class="text-indigo-600">{{ number_format($approvedUsed) }}</span> / {{ number_format($totalQuota) }} Approved Visitors
            @if($subscription)
                <span class="text-slate-400 font-normal mx-2">|</span>
                Valid Till: <span class="text-slate-700">{{ $subscription->effectiveEndDate()?->format('d M Y') ?? 'Active' }}</span>
            @endif
        </p>
        @php $pct = $totalQuota > 0 ? min(100, round(($approvedUsed / $totalQuota) * 100)) : 0; @endphp
        <div class="w-full max-w-md h-2 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full {{ $pct >= 90 ? 'bg-rose-500' : 'bg-indigo-600' }}" style="width: {{ $pct }}%"></div>
        </div>
    </div>
    <div class="flex items-center gap-3 shrink-0">
        <a href="{{ route('public.organizer', $organization->slug) }}" target="_blank" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50">
            View Public Page
        </a>
        <a href="{{ route('organizer.billing') }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm">
            Upgrade / + Add Capacity
        </a>
    </div>
</div>

<!-- Live KPI Counters -->
<div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-4">
        <p class="text-xs font-semibold text-slate-500">Total Events</p>
        <p class="text-2xl font-black text-slate-900 mt-1">{{ $totals['events'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4">
        <p class="text-xs font-semibold text-slate-500">Submitted</p>
        <p class="text-2xl font-black text-slate-900 mt-1">{{ $totals['registered'] }}</p>
    </div>
    <div class="bg-amber-50 rounded-2xl border border-amber-200 p-4">
        <p class="text-xs font-semibold text-amber-800">Pending Review</p>
        <p class="text-2xl font-black text-amber-900 mt-1">{{ $totals['pending'] }}</p>
    </div>
    <div class="bg-indigo-50 rounded-2xl border border-indigo-200 p-4">
        <p class="text-xs font-semibold text-indigo-800">Approved</p>
        <p class="text-2xl font-black text-indigo-900 mt-1">{{ $totals['approved'] }}</p>
    </div>
    <div class="bg-emerald-50 rounded-2xl border border-emerald-200 p-4">
        <p class="text-xs font-semibold text-emerald-800">Checked-In (Present)</p>
        <p class="text-2xl font-black text-emerald-900 mt-1">{{ $totals['checked_in'] }}</p>
    </div>
    <div class="bg-rose-50 rounded-2xl border border-rose-200 p-4">
        <p class="text-xs font-semibold text-rose-800">Not Arrived (No-Show)</p>
        <p class="text-2xl font-black text-rose-900 mt-1">{{ $totals['no_show'] }}</p>
    </div>
</div>

<!-- Events Attendance Table -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="font-bold text-slate-900">Your Events &amp; Live Attendance</h2>
        <a href="{{ route('organizer.events.create') }}" class="text-xs font-bold text-indigo-600 hover:underline">+ New Event</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Event</th>
                    <th class="px-5 py-3">Date</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-center">Approved</th>
                    <th class="px-5 py-3 text-center">Present</th>
                    <th class="px-5 py-3 text-center">No-Show</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($events as $event)
                    @php $noShow = max(0, $event->approved_count - $event->checked_in_count); @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3.5 font-semibold text-slate-900">
                            <a href="{{ route('organizer.events.show', $event) }}" class="hover:text-indigo-600">{{ $event->title }}</a>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-500">{{ $event->event_start_at->format('d M Y, h:i A') }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $event->status === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ strtoupper($event->status) }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-center font-bold">{{ $event->approved_count }}</td>
                        <td class="px-5 py-3.5 text-center font-bold text-emerald-600">{{ $event->checked_in_count }}</td>
                        <td class="px-5 py-3.5 text-center font-bold text-rose-600">{{ $noShow }}</td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('organizer.leads.index', ['event_id' => $event->id, 'tab' => 'no_show']) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Attendance</a>
                            <a href="{{ route('scanner.show', $event->id) }}" class="text-xs font-semibold text-emerald-600 hover:underline">Scanner</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-8 text-center text-slate-500">No events yet. Click "+ Create Event" to launch your first event.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
