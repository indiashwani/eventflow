@extends('layouts.dashboard')

@section('page_title', $event->title)

@section('content')
@php $noShow = max(0, $event->approved_count - $event->checked_in_count); @endphp
<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800">{{ strtoupper($event->status) }}</span>
                    <h2 class="text-2xl font-black text-slate-900 mt-2">{{ $event->title }}</h2>
                    <p class="text-sm text-slate-500 mt-1">{{ $event->event_start_at->format('D, d M Y • h:i A') }} &bull; {{ $event->venue_name }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('organizer.events.edit', $event) }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-xs font-bold">Edit Form</a>
                    <a href="{{ route('scanner.show', $event->id) }}" class="px-3.5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">Launch Scanner</a>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mt-6 text-center">
                <div class="rounded-xl bg-slate-50 p-3 border border-slate-200"><p class="text-xl font-black">{{ $event->total_count }}</p><p class="text-[11px] text-slate-500">Registered</p></div>
                <div class="rounded-xl bg-amber-50 p-3 border border-amber-200"><p class="text-xl font-black text-amber-800">{{ $event->pending_count }}</p><p class="text-[11px] text-amber-700">Pending</p></div>
                <div class="rounded-xl bg-indigo-50 p-3 border border-indigo-200"><p class="text-xl font-black text-indigo-800">{{ $event->approved_count }}</p><p class="text-[11px] text-indigo-700">Approved</p></div>
                <div class="rounded-xl bg-emerald-50 p-3 border border-emerald-200"><p class="text-xl font-black text-emerald-800">{{ $event->checked_in_count }}</p><p class="text-[11px] text-emerald-700">Present</p></div>
                <div class="rounded-xl bg-rose-50 p-3 border border-rose-200"><p class="text-xl font-black text-rose-800">{{ $noShow }}</p><p class="text-[11px] text-rose-700">No-Show</p></div>
            </div>

            <div class="mt-5 flex flex-wrap gap-3">
                <a href="{{ route('organizer.leads.index', ['event_id' => $event->id]) }}" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-bold">Manage Leads &amp; Approvals</a>
                <a href="{{ route('organizer.leads.index', ['event_id' => $event->id, 'tab' => 'no_show']) }}" class="px-4 py-2 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold">View No-Show Visitors ({{ $noShow }})</a>
                <a href="{{ route('organizer.leads.export', ['event_id' => $event->id, 'filter' => 'no_show']) }}" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Export No-Show CSV</a>
            </div>
        </div>

        <!-- Email Notification Logs -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-900">Automated Email &amp; Reminder Delivery Logs</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 text-slate-500 uppercase">
                        <tr><th class="px-4 py-2.5">Recipient</th><th class="px-4 py-2.5">Type</th><th class="px-4 py-2.5">Status</th><th class="px-4 py-2.5">Sent At</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($emailLogs as $log)
                            <tr>
                                <td class="px-4 py-2.5 font-medium">{{ $log->recipient_email }}</td>
                                <td class="px-4 py-2.5">{{ $log->email_type }}</td>
                                <td class="px-4 py-2.5"><span class="px-2 py-0.5 rounded-full font-bold {{ $log->status === 'sent' ? 'bg-emerald-100 text-emerald-700' : ($log->status === 'failed' ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-600') }}">{{ strtoupper($log->status) }}</span></td>
                                <td class="px-4 py-2.5 text-slate-500">{{ $log->sent_at?->format('d M Y, h:i A') ?? 'Queued' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">No email logs yet for this event.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Shareable Registration Link & Poster QR -->
    <div class="lg:col-span-4 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm text-center space-y-4">
            <h3 class="font-extrabold text-slate-900">Shareable Registration QR</h3>
            <div class="inline-block p-3 bg-white border border-slate-200 rounded-2xl">
                {!! $posterQrSvg !!}
            </div>
            <div class="text-left bg-slate-50 p-3 rounded-xl border border-slate-200">
                <p class="text-[10px] font-bold uppercase text-slate-400">Public Registration URL</p>
                <a href="{{ $event->publicUrl() }}" target="_blank" class="text-xs font-semibold text-indigo-600 break-all hover:underline">{{ $event->publicUrl() }}</a>
            </div>
            <div class="text-left bg-slate-50 p-3 rounded-xl border border-slate-200">
                <p class="text-[10px] font-bold uppercase text-slate-400">Short Share Link</p>
                <a href="{{ route('public.event.short', $event->slug) }}" target="_blank" class="text-xs font-semibold text-indigo-600 break-all hover:underline">{{ route('public.event.short', $event->slug) }}</a>
            </div>
        </div>
    </div>
</div>
@endsection
