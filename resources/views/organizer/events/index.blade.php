@extends('layouts.dashboard')

@section('page_title', 'My Events & Registration Forms')

@section('content')
<div class="flex items-center justify-between">
    <p class="text-sm text-slate-600">Create events, customize lead forms, share QR links, and launch the Gate Scanner.</p>
    @if($canCreate)
        <a href="{{ route('organizer.events.create') }}" class="px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold hover:bg-indigo-700">+ Create New Event</a>
    @else
        <a href="{{ route('organizer.billing') }}" class="px-4 py-2.5 rounded-xl bg-amber-500 text-white text-sm font-bold">Upgrade Plan to Add More Events</a>
    @endif
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($events as $event)
        @php $noShow = max(0, $event->approved_count - $event->checked_in_count); @endphp
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between space-y-4">
            <div>
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $event->status === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">{{ strtoupper($event->status) }}</span>
                    <span class="text-xs text-slate-400">{{ $event->category }}</span>
                </div>
                <h3 class="text-lg font-extrabold text-slate-900 mt-2">{{ $event->title }}</h3>
                <p class="text-xs text-slate-500 mt-1">{{ $event->event_start_at->format('d M Y, h:i A') }} &bull; {{ $event->venue_name }}</p>

                <div class="grid grid-cols-4 gap-2 text-center mt-4 bg-slate-50 rounded-xl p-2.5 text-xs">
                    <div><p class="font-black text-slate-900">{{ $event->total_count }}</p><p class="text-[10px] text-slate-500">Total</p></div>
                    <div><p class="font-black text-amber-600">{{ $event->pending_count }}</p><p class="text-[10px] text-slate-500">Pending</p></div>
                    <div><p class="font-black text-emerald-600">{{ $event->checked_in_count }}</p><p class="text-[10px] text-slate-500">Present</p></div>
                    <div><p class="font-black text-rose-600">{{ $noShow }}</p><p class="text-[10px] text-slate-500">No-Show</p></div>
                </div>
            </div>

            <div class="space-y-2 pt-2 border-t border-slate-100">
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('organizer.events.show', $event) }}" class="text-center py-2 rounded-lg bg-slate-900 text-white text-xs font-bold">Manage &amp; QR</a>
                    <a href="{{ route('scanner.show', $event->id) }}" class="text-center py-2 rounded-lg bg-emerald-600 text-white text-xs font-bold">Gate Scanner</a>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center">
                    <a href="{{ route('organizer.events.edit', $event) }}" class="py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold">Edit Form</a>
                    <a href="{{ route('public.event', [$organization->slug, $event->slug]) }}" target="_blank" class="py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold">Public Link</a>
                    <form method="POST" action="{{ route('organizer.events.duplicate', $event) }}">
                        @csrf
                        <button type="submit" class="w-full py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold">Clone</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
            No events created yet.
        </div>
    @endforelse
</div>
@endsection
