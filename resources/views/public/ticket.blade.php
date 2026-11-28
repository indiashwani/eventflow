@extends('layouts.app')

@section('title', 'Digital Entry Pass — ' . $registration->event->title)

@section('content')
<div class="bg-slate-50 min-h-[80vh] py-10 sm:py-14 px-4">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white border-2 border-slate-900 shadow-[8px_8px_0px_0px_#0f172a] overflow-hidden">
            {{-- Pass Top Bar --}}
            <div class="bg-indigo-950 text-white border-b-2 border-slate-900 px-6 py-5 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="text-[11px] font-black uppercase tracking-widest text-indigo-300">
                        {{ $registration->event->organizer->name ?? 'EventFlow Verified Pass' }}
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight uppercase mt-1">
                        {{ $registration->event->title }}
                    </h1>
                </div>
                <span class="bg-emerald-600 text-white border-2 border-white px-3 py-1 text-xs font-black uppercase tracking-widest">
                    Approved Pass
                </span>
            </div>

            <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                {{-- Left: Attendee & Event Details --}}
                <div class="md:col-span-7 space-y-4">
                    <div class="bg-slate-50 border-2 border-slate-900 p-4">
                        <div class="text-[11px] font-black uppercase tracking-widest text-slate-500">Pass Holder</div>
                        <div class="text-lg sm:text-xl font-black text-slate-900 mt-0.5">{{ $registration->full_name }}</div>
                        @if($registration->organization_name ?? false)
                            <div class="text-xs font-bold text-indigo-700 mt-0.5">{{ $registration->organization_name }}</div>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-white border-2 border-slate-900 p-3">
                            <div class="text-[10px] font-black uppercase tracking-widest text-slate-500">Reference Code</div>
                            <div class="text-sm font-mono font-black text-slate-900 mt-1 select-all">{{ $registration->reference_code }}</div>
                        </div>
                        <div class="bg-white border-2 border-slate-900 p-3">
                            <div class="text-[10px] font-black uppercase tracking-widest text-slate-500">Check-In Status</div>
                            <div class="text-xs font-black uppercase tracking-wider mt-1 {{ ($registration->checked_in_at ?? null) ? 'text-emerald-700' : 'text-indigo-700' }}">
                                {{ ($registration->checked_in_at ?? null) ? 'Checked In' : 'Valid for Entry' }}
                            </div>
                        </div>
                    </div>

                    @if($registration->event->starts_at || $registration->event->venue)
                    <div class="bg-slate-50 border-2 border-slate-900 p-4 space-y-2 text-xs sm:text-sm">
                        @if($registration->event->starts_at)
                        <div>
                            <span class="font-black uppercase tracking-wider text-slate-500 block text-[10px]">Date &amp; Time</span>
                            <span class="font-bold text-slate-900">{{ $registration->event->starts_at->format('D, M d, Y · h:i A') }}</span>
                        </div>
                        @endif
                        @if($registration->event->venue)
                        <div>
                            <span class="font-black uppercase tracking-wider text-slate-500 block text-[10px]">Venue</span>
                            <span class="font-bold text-slate-900">{{ $registration->event->venue }}</span>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>

                {{-- Right: QR Block --}}
                <div class="md:col-span-5 flex flex-col items-center justify-center bg-slate-50 border-2 border-slate-900 p-5 shadow-[4px_4px_0px_0px_#4f46e5]">
                    <div class="bg-white border-2 border-slate-900 p-2.5">
                        <img src="{{ $qrDataUri }}" alt="QR Pass {{ $registration->reference_code }}" class="w-44 h-44 object-contain">
                    </div>
                    <p class="mt-3 text-[11px] font-black uppercase tracking-widest text-slate-700 text-center">
                        Present QR at Gate
                    </p>
                </div>
            </div>

            {{-- Footer Actions --}}
            <div class="bg-slate-100 border-t-2 border-slate-900 px-6 py-4 flex flex-col sm:flex-row gap-3 justify-between items-stretch sm:items-center">
                <a href="{{ \Illuminate\Support\Facades\URL::signedRoute('public.ticket.pdf', ['registration' => $registration->id]) }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black uppercase tracking-widest border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] transition-colors">
                    Download PDF Ticket
                </a>
                @if($registration->event->venue_map_url)
                <a href="{{ $registration->event->venue_map_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white hover:bg-slate-900 hover:text-white text-slate-900 text-xs font-black uppercase tracking-widest border-2 border-slate-900 transition-colors">
                    Open Venue Map
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
