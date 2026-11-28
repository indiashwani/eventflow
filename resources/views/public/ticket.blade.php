@extends('layouts.app')

@section('title', 'Official Event Pass — '.$registration->reference_code)

@section('content')
<div class="max-w-xl mx-auto my-10 px-4">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-slate-900 to-indigo-900 text-white p-6 text-center">
            <p class="text-xs font-bold uppercase tracking-widest text-indigo-300">Official Event Invitation</p>
            <h1 class="text-2xl font-black mt-1">{{ $registration->event->title }}</h1>
            <p class="text-xs text-slate-300 mt-1">Hosted by {{ $registration->organization->name }}</p>
        </div>

        <div class="p-6 text-center space-y-5">
            <div>
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-extrabold">{{ strtoupper($registration->ticket_category) }} PASS &bull; APPROVED</span>
                <h2 class="text-2xl font-extrabold text-slate-900 mt-2">{{ $registration->full_name }}</h2>
                <p class="text-xs font-mono text-slate-500 mt-0.5">Ticket ID: {{ $registration->reference_code }}</p>
            </div>

            <div class="inline-block p-4 bg-white rounded-2xl border-2 border-slate-200 shadow-inner">
                <img src="{{ $qrDataUri }}" alt="QR Pass" class="w-56 h-56 mx-auto">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mt-2">Scan at Event Entry Gate</p>
            </div>

            <div class="grid grid-cols-2 gap-3 text-left bg-slate-50 rounded-2xl p-4 border border-slate-200 text-xs">
                <div>
                    <p class="text-slate-400 font-bold uppercase">Date &amp; Time</p>
                    <p class="font-bold text-slate-900 mt-0.5">{{ $registration->event->event_start_at->format('d M Y, h:i A') }}</p>
                </div>
                <div>
                    <p class="text-slate-400 font-bold uppercase">Venue</p>
                    <p class="font-bold text-slate-900 mt-0.5">{{ $registration->event->venue_name }}</p>
                </div>
            </div>

            <div class="flex flex-wrap justify-center gap-3 pt-2">
                <a href="{{ \Illuminate\Support\Facades\URL::signedRoute('public.ticket.pdf', ['registration' => $registration->id]) }}"
                   class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm">
                    Download PDF Ticket
                </a>
                @if($registration->event->venue_map_url)
                    <a href="{{ $registration->event->venue_map_url }}" target="_blank"
                       class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-sm">
                        Google Maps Directions
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
