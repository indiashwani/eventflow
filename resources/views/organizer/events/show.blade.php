@extends('layouts.dashboard')

@section('page_title', $event->title)

@section('content')
@php $noShow = max(0, $event->approved_count - $event->checked_in_count); @endphp
<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <span class="px-2.5 py-0.5 border border-slate-900 text-[10px] font-black uppercase bg-indigo-600 text-white">{{ $event->status }}</span>
                    <h2 class="text-2xl font-black uppercase tracking-tight text-slate-900 mt-2">{{ $event->title }}</h2>
                    <p class="text-xs font-semibold text-slate-600 mt-1">{{ $event->event_start_at->format('D, d M Y • h:i A') }} &bull; {{ $event->venue_name }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('organizer.events.edit', $event) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 border-2 border-slate-900 text-xs font-black uppercase">Edit Form</a>
                    <a href="{{ route('scanner.show', $event->id) }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-xs font-black uppercase">Launch Scanner</a>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mt-6 text-center">
                <div class="bg-slate-50 p-3 border-2 border-slate-900"><p class="text-2xl font-black">{{ $event->total_count }}</p><p class="text-[10px] font-black uppercase text-slate-500">Registered</p></div>
                <div class="bg-amber-50 p-3 border-2 border-slate-900"><p class="text-2xl font-black text-amber-800">{{ $event->pending_count }}</p><p class="text-[10px] font-black uppercase text-amber-800">Pending</p></div>
                <div class="bg-indigo-50 p-3 border-2 border-slate-900"><p class="text-2xl font-black text-indigo-800">{{ $event->approved_count }}</p><p class="text-[10px] font-black uppercase text-indigo-800">Approved</p></div>
                <div class="bg-emerald-50 p-3 border-2 border-slate-900"><p class="text-2xl font-black text-emerald-800">{{ $event->checked_in_count }}</p><p class="text-[10px] font-black uppercase text-emerald-800">Present</p></div>
                <div class="bg-rose-50 p-3 border-2 border-slate-900"><p class="text-2xl font-black text-rose-800">{{ $noShow }}</p><p class="text-[10px] font-black uppercase text-rose-800">No-Show</p></div>
            </div>

            <div class="mt-5 flex flex-wrap gap-3">
                <a href="{{ route('organizer.leads.index', ['event_id' => $event->id]) }}" class="px-4 py-2.5 bg-indigo-600 text-white border-2 border-slate-900 text-xs font-black uppercase">Manage Leads &amp; Approvals</a>
                <a href="{{ route('organizer.leads.index', ['event_id' => $event->id, 'tab' => 'no_show']) }}" class="px-4 py-2.5 bg-rose-50 text-rose-800 border-2 border-slate-900 text-xs font-black uppercase">View No-Show ({{ $noShow }})</a>
                <a href="{{ route('organizer.leads.export', ['event_id' => $event->id, 'filter' => 'no_show']) }}" class="px-4 py-2.5 bg-white text-slate-900 border-2 border-slate-900 text-xs font-black uppercase">Export No-Show CSV</a>
            </div>
        </div>

        <!-- Email Notification Logs -->
        <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] overflow-hidden">
            <div class="px-5 py-4 bg-slate-900 text-white border-b-2 border-slate-900">
                <h3 class="font-black uppercase tracking-wider text-xs">Automated Email &amp; Reminder Delivery Logs</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-100 border-b-2 border-slate-900 text-slate-700 font-black uppercase">
                        <tr><th class="px-4 py-2.5">Recipient</th><th class="px-4 py-2.5">Type</th><th class="px-4 py-2.5">Status</th><th class="px-4 py-2.5">Sent At</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($emailLogs as $log)
                            <tr>
                                <td class="px-4 py-2.5 font-bold">{{ $log->recipient_email }}</td>
                                <td class="px-4 py-2.5 uppercase font-semibold">{{ $log->email_type }}</td>
                                <td class="px-4 py-2.5"><span class="px-2 py-0.5 border border-slate-900 font-black uppercase text-[10px] {{ $log->status === 'sent' ? 'bg-emerald-100 text-emerald-900' : ($log->status === 'failed' ? 'bg-rose-100 text-rose-900' : 'bg-slate-100 text-slate-700') }}">{{ $log->status }}</span></td>
                                <td class="px-4 py-2.5 text-slate-600 font-semibold">{{ $log->sent_at?->format('d M Y, h:i A') ?? 'Queued' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center font-bold text-slate-400">No email logs yet for this event.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Shareable Registration Link & Poster QR -->
    <div class="lg:col-span-4 space-y-6">
        <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#4f46e5] p-6 text-center space-y-4">
            <h3 class="font-black uppercase tracking-tight text-slate-900">Shareable Registration QR</h3>
            <div class="inline-block p-3 bg-white border-2 border-slate-900">
                {!! $posterQrSvg !!}
            </div>
            <div class="text-left bg-slate-50 p-3 border-2 border-slate-900">
                <p class="text-[10px] font-black uppercase text-slate-500">Public Registration URL</p>
                <a href="{{ $event->publicUrl() }}" target="_blank" class="text-xs font-bold text-indigo-600 break-all hover:underline">{{ $event->publicUrl() }}</a>
            </div>
            <div class="text-left bg-slate-50 p-3 border-2 border-slate-900">
                <p class="text-[10px] font-black uppercase text-slate-500">Short Share Link</p>
                <a href="{{ route('public.event.short', $event->slug) }}" target="_blank" class="text-xs font-bold text-indigo-600 break-all hover:underline">{{ route('public.event.short', $event->slug) }}</a>
            </div>
        </div>
    </div>
</div>
@endsection
