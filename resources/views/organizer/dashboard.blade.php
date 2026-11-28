@extends('layouts.dashboard')

@section('page_title', 'Organizer Overview')

@section('content')
<!-- Top Quota Meter -->
<div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div class="space-y-2 flex-1">
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-[11px] font-black uppercase tracking-widest text-slate-500">Active Plan:</span>
            <span class="px-2.5 py-0.5 border-2 border-slate-900 text-xs font-black uppercase {{ $subscription?->is_trial ? 'bg-amber-100 text-amber-900' : 'bg-indigo-600 text-white' }}">
                {{ $subscription ? $subscription->plan->name : 'No Active Plan' }}
            </span>
            @if($subscription?->is_trial)
                <span class="text-xs font-extrabold text-rose-700">Auto-purges on {{ $subscription->effectiveEndDate()?->format('d M Y, h:i A') }}</span>
            @endif
        </div>
        <p class="text-sm font-black text-slate-900">
            Used: <span class="text-indigo-600">{{ number_format($approvedUsed) }}</span> / {{ number_format($totalQuota) }} Approved Visitors
            @if($subscription)
                <span class="text-slate-400 mx-2">|</span>
                Valid Till: <span class="text-slate-800">{{ $subscription->effectiveEndDate()?->format('d M Y') ?? 'Active' }}</span>
            @endif
        </p>
        @php $pct = $totalQuota > 0 ? min(100, round(($approvedUsed / $totalQuota) * 100)) : 0; @endphp
        <div class="w-full max-w-md h-3 bg-slate-100 border-2 border-slate-900 overflow-hidden">
            <div class="h-full {{ $pct >= 90 ? 'bg-rose-600' : 'bg-indigo-600' }}" style="width: {{ $pct }}%"></div>
        </div>
    </div>
    <div class="flex flex-wrap items-center gap-3 shrink-0">
        <a href="{{ route('public.organizer', $organization->slug) }}" target="_blank" class="px-4 py-2.5 bg-white hover:bg-slate-100 border-2 border-slate-900 text-xs font-black uppercase tracking-wider text-slate-900">
            View Public Page &nearr;
        </a>
        <a href="{{ route('organizer.billing') }}" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] text-xs font-black uppercase tracking-wider">
            Upgrade / + Capacity
        </a>
    </div>
</div>

<!-- Live KPI Counters -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
    <div class="bg-white border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] p-4">
        <p class="text-[11px] font-black uppercase text-slate-500">Total Events</p>
        <p class="text-3xl font-black text-slate-900 mt-1">{{ $totals['events'] }}</p>
    </div>
    <div class="bg-white border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] p-4">
        <p class="text-[11px] font-black uppercase text-slate-500">Submitted</p>
        <p class="text-3xl font-black text-slate-900 mt-1">{{ $totals['registered'] }}</p>
    </div>
    <div class="bg-amber-50 border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] p-4">
        <p class="text-[11px] font-black uppercase text-amber-900">Pending</p>
        <p class="text-3xl font-black text-amber-950 mt-1">{{ $totals['pending'] }}</p>
    </div>
    <div class="bg-indigo-50 border-2 border-slate-900 shadow-[4px_4px_0px_0px_#4f46e5] p-4">
        <p class="text-[11px] font-black uppercase text-indigo-900">Approved</p>
        <p class="text-3xl font-black text-indigo-700 mt-1">{{ $totals['approved'] }}</p>
    </div>
    <div class="bg-emerald-50 border-2 border-slate-900 shadow-[4px_4px_0px_0px_#059669] p-4">
        <p class="text-[11px] font-black uppercase text-emerald-900">Present</p>
        <p class="text-3xl font-black text-emerald-700 mt-1">{{ $totals['checked_in'] }}</p>
    </div>
    <div class="bg-rose-50 border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] p-4">
        <p class="text-[11px] font-black uppercase text-rose-900">No-Show</p>
        <p class="text-3xl font-black text-rose-700 mt-1">{{ $totals['no_show'] }}</p>
    </div>
</div>

<!-- Events Attendance Table -->
<div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] overflow-hidden">
    <div class="px-5 py-4 bg-slate-900 text-white border-b-2 border-slate-900 flex items-center justify-between">
        <h2 class="font-black uppercase tracking-wider text-sm">Your Events &amp; Live Attendance</h2>
        <a href="{{ route('organizer.events.create') }}" class="px-3 py-1.5 bg-indigo-600 border border-white text-[11px] font-black uppercase hover:bg-indigo-500">+ New Event</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-100 border-b-2 border-slate-900 text-[11px] font-black uppercase text-slate-700">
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
            <tbody class="divide-y-2 divide-slate-200">
                @forelse($events as $event)
                    @php $noShow = max(0, $event->approved_count - $event->checked_in_count); @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3.5 font-extrabold text-slate-900">
                            <a href="{{ route('organizer.events.show', $event) }}" class="hover:text-indigo-600 underline decoration-2">{{ $event->title }}</a>
                        </td>
                        <td class="px-5 py-3.5 text-xs font-semibold text-slate-600">{{ $event->event_start_at->format('d M Y, h:i A') }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 border border-slate-900 text-[10px] font-black uppercase {{ $event->status === 'published' ? 'bg-emerald-100 text-emerald-900' : 'bg-slate-100 text-slate-700' }}">{{ $event->status }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-center font-black">{{ $event->approved_count }}</td>
                        <td class="px-5 py-3.5 text-center font-black text-emerald-700">{{ $event->checked_in_count }}</td>
                        <td class="px-5 py-3.5 text-center font-black text-rose-700">{{ $noShow }}</td>
                        <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('organizer.leads.index', ['event_id' => $event->id, 'tab' => 'no_show']) }}" class="px-2.5 py-1 bg-indigo-50 border border-slate-900 text-[11px] font-black uppercase text-indigo-700 hover:bg-indigo-600 hover:text-white">Attendance</a>
                            <a href="{{ route('scanner.show', $event->id) }}" class="px-2.5 py-1 bg-emerald-600 border border-slate-900 text-[11px] font-black uppercase text-white hover:bg-emerald-700">Scanner</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-sm font-bold text-slate-500">No events yet. Click "+ Create Event" to launch your first event.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
