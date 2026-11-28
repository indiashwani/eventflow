@extends('layouts.dashboard')

@section('page_title', 'My Events & Registration Forms')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm font-semibold text-slate-600">Create events, customize lead forms, share QR links, and launch the Gate Scanner.</p>
    @if($canCreate)
        <a href="{{ route('organizer.events.create') }}" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] text-xs font-black uppercase tracking-wider">+ Create New Event</a>
    @else
        <a href="{{ route('organizer.billing') }}" class="px-5 py-2.5 bg-amber-400 text-slate-900 border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] text-xs font-black uppercase tracking-wider">Upgrade Plan to Add More Events</a>
    @endif
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($events as $event)
        @php $noShow = max(0, $event->approved_count - $event->checked_in_count); @endphp
        <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-5 flex flex-col justify-between space-y-4">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="px-2.5 py-0.5 border border-slate-900 text-[10px] font-black uppercase {{ $event->status === 'published' ? 'bg-emerald-100 text-emerald-900' : 'bg-slate-100 text-slate-800' }}">{{ $event->status }}</span>
                    <span class="text-[11px] font-bold uppercase text-indigo-600">{{ $event->category }}</span>
                </div>
                <h3 class="text-lg font-black uppercase text-slate-900 mt-3">{{ $event->title }}</h3>
                <p class="text-xs font-semibold text-slate-600 mt-1">{{ $event->event_start_at->format('d M Y, h:i A') }} &bull; {{ $event->venue_name }}</p>

                <div class="grid grid-cols-4 gap-2 text-center mt-4 bg-slate-50 border-2 border-slate-900 p-2.5 text-xs">
                    <div><p class="font-black text-slate-900 text-base">{{ $event->total_count }}</p><p class="text-[10px] font-bold uppercase text-slate-500">Total</p></div>
                    <div><p class="font-black text-amber-700 text-base">{{ $event->pending_count }}</p><p class="text-[10px] font-bold uppercase text-slate-500">Pending</p></div>
                    <div><p class="font-black text-emerald-700 text-base">{{ $event->checked_in_count }}</p><p class="text-[10px] font-bold uppercase text-slate-500">Present</p></div>
                    <div><p class="font-black text-rose-700 text-base">{{ $noShow }}</p><p class="text-[10px] font-bold uppercase text-slate-500">No-Show</p></div>
                </div>
            </div>

            <div class="space-y-2 pt-3 border-t-2 border-slate-200">
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('organizer.events.show', $event) }}" class="text-center py-2 bg-slate-900 hover:bg-indigo-600 text-white border-2 border-slate-900 text-xs font-black uppercase">Manage &amp; QR</a>
                    <a href="{{ route('scanner.show', $event->id) }}" class="text-center py-2 bg-emerald-600 hover:bg-emerald-700 text-white border-2 border-slate-900 text-xs font-black uppercase">Gate Scanner</a>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center">
                    <a href="{{ route('organizer.events.edit', $event) }}" class="py-1.5 bg-slate-100 hover:bg-slate-200 border border-slate-900 text-[11px] font-black uppercase">Edit Form</a>
                    <a href="{{ route('public.event', [$organization->slug, $event->slug]) }}" target="_blank" class="py-1.5 bg-indigo-50 hover:bg-indigo-100 border border-slate-900 text-indigo-700 text-[11px] font-black uppercase">Public Link</a>
                    <form method="POST" action="{{ route('organizer.events.duplicate', $event) }}">
                        @csrf
                        <button type="submit" class="w-full py-1.5 bg-slate-100 hover:bg-slate-200 border border-slate-900 text-[11px] font-black uppercase">Clone</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white border-2 border-slate-900 p-10 text-center font-bold text-slate-500">
            No events created yet.
        </div>
    @endforelse
</div>
@endsection
