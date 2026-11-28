@extends('layouts.app')

@section('title', 'Select Event for Gate Scanner — EventFlow')

@section('content')
<div class="max-w-3xl mx-auto my-10 px-4 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b-2 border-slate-900">
        <div>
            <span class="px-2.5 py-1 bg-emerald-600 text-white border border-slate-900 text-[10px] font-black uppercase tracking-widest">Gate Operations</span>
            <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-slate-900 mt-2">Select Event to Scan Tickets</h2>
        </div>
        @if(auth()->user()->isStaff())
            <a href="{{ route('staff.profile') }}" class="px-4 py-2 bg-indigo-600 text-white border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-xs font-black uppercase">My Profile</a>
        @endif
    </div>
    <div class="grid sm:grid-cols-2 gap-5">
        @forelse($events as $event)
            <a href="{{ route('scanner.show', $event->id) }}" class="block bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[3px_3px_0px_0px_#059669] transition-all p-5">
                <span class="text-xs font-black text-emerald-700 uppercase">{{ $event->event_start_at->format('d M Y, h:i A') }}</span>
                <h3 class="text-lg font-black uppercase text-slate-900 mt-1">{{ $event->title }}</h3>
                <p class="text-xs font-semibold text-slate-600 mt-1">{{ $event->venue_name }}</p>
                <span class="inline-block mt-4 px-3.5 py-2 bg-emerald-600 text-white border-2 border-slate-900 text-xs font-black uppercase">Open Camera Scanner &rarr;</span>
            </a>
        @empty
            <div class="col-span-full bg-white border-2 border-slate-900 p-8 text-center font-bold text-slate-500">
                No active events assigned to your account.
            </div>
        @endforelse
    </div>
</div>
@endsection
