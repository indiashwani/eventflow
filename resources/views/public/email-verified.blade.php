@extends('layouts.app')

@section('title', 'Email Verified — ' . $registration->event->title)

@section('content')
<div class="bg-slate-50 min-h-[75vh] py-12 sm:py-16 px-4">
    <div class="max-w-xl mx-auto">
        <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] overflow-hidden">
            <div class="bg-emerald-600 border-b-2 border-slate-900 px-6 py-4 flex items-center justify-between gap-3">
                <span class="text-xs font-black uppercase tracking-widest text-white">Identity Confirmed</span>
                <span class="bg-slate-900 text-white text-[11px] font-mono font-bold px-2.5 py-0.5 uppercase tracking-wider">Verified</span>
            </div>

            <div class="p-6 sm:p-10 text-center">
                <div class="w-16 h-16 bg-emerald-50 border-2 border-slate-900 text-emerald-700 flex items-center justify-center mx-auto mb-6 shadow-[4px_4px_0px_0px_#0f172a]">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" d="M5 13l4 4L19 7"/></svg>
                </div>

                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight uppercase mb-3">
                    Email Verified
                </h1>
                <p class="text-sm sm:text-base text-slate-700 leading-relaxed mb-6">
                    Thank you, <span class="font-bold text-slate-900">{{ $registration->full_name }}</span>! Your email address for
                    <span class="font-bold text-indigo-700">{{ $registration->event->title }}</span> has been verified.
                </p>

                <div class="bg-slate-50 border-2 border-slate-900 p-4 mb-6 inline-block w-full max-w-sm">
                    <div class="text-[11px] font-black uppercase tracking-widest text-slate-500 mb-1">Registration Reference</div>
                    <div class="text-lg sm:text-xl font-mono font-black text-slate-900 tracking-wider select-all">
                        {{ $registration->reference_code }}
                    </div>
                </div>

                <div class="bg-indigo-50 border-2 border-slate-900 p-4 text-left text-xs sm:text-sm text-slate-800 font-medium mb-6">
                    @if(($registration->status ?? null) === 'approved')
                        Your pass is approved! Check your inbox for your QR Digital Pass email.
                    @else
                        Your registration is now queued with the organizer. As soon as your pass is approved, your Digital QR Ticket will be delivered to your email.
                    @endif
                </div>

                <a href="{{ route('landing') }}" class="inline-flex items-center justify-center w-full sm:w-auto px-6 py-3 bg-slate-900 hover:bg-indigo-600 text-white text-xs font-black uppercase tracking-widest border-2 border-slate-900 shadow-[4px_4px_0px_0px_#4f46e5] transition-colors">
                    Back to EventFlow Home
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
