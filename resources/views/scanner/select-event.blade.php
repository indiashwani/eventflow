@extends('layouts.app')

@section('title', 'Select Event for Gate Scanner — EventFlow')

@section('content')
<div class="max-w-3xl mx-auto my-10 px-4 space-y-5">
    <div class="flex items-center justify-between gap-3">
        <h2 class="text-2xl font-extrabold text-slate-900">Select Event to Scan Tickets</h2>
        @if(auth()->user()->isStaff())
            <a href="{{ route('staff.profile') }}" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-bold">My Profile</a>
        @endif
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        @forelse($events as $event)
            <a href="{{ route('scanner.show', $event->id) }}" class="block bg-white rounded-2xl border border-slate-200 p-5 hover:border-emerald-500 shadow-sm transition">
                <span class="text-xs font-bold text-emerald-600 uppercase">{{ $event->event_start_at->format('d M Y, h:i A') }}</span>
                <h3 class="text-lg font-extrabold text-slate-900 mt-1">{{ $event->title }}</h3>
                <p class="text-xs text-slate-500 mt-1">{{ $event->venue_name }}</p>
                <span class="inline-block mt-4 px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold">Open Camera Scanner &rarr;</span>
            </a>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">
                No active events assigned to your account.
            </div>
        @endforelse
    </div>
</div>
@endsection
