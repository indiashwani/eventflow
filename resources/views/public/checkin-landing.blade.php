@extends('layouts.app')

@section('title', 'Pass Check-In Verification')

@section('content')
<div class="bg-slate-50 min-h-[75vh] py-12 sm:py-16 px-4">
    <div class="max-w-lg mx-auto">
        <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] overflow-hidden">
            <div class="{{ $verified ? 'bg-emerald-600' : 'bg-rose-600' }} border-b-2 border-slate-900 px-6 py-4 flex items-center justify-between gap-3">
                <span class="text-xs font-black uppercase tracking-widest text-white">
                    EventFlow Gate Verification
                </span>
                <span class="bg-slate-900 text-white text-[11px] font-mono font-bold px-2.5 py-0.5 uppercase tracking-wider">
                    {{ $verified ? 'Authentic' : 'Restricted' }}
                </span>
            </div>

            <div class="p-6 sm:p-8 text-center">
                @if($verified)
                    <div class="w-16 h-16 bg-emerald-50 border-2 border-slate-900 text-emerald-700 flex items-center justify-center mx-auto mb-5 shadow-[4px_4px_0px_0px_#0f172a]">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tight mb-2">Valid Pass Token</h1>
                    <p class="text-sm text-slate-600 mb-6">
                        This QR code matches an approved attendee pass. Gate staff must use the Scanner Console to mark entry.
                    </p>

                    <div class="bg-slate-50 border-2 border-slate-900 p-4 text-left space-y-2 mb-6 text-sm">
                        <div class="flex justify-between gap-2 border-b border-slate-300 pb-2">
                            <span class="text-xs font-black uppercase tracking-wider text-slate-500">Event</span>
                            <span class="font-bold text-slate-900 text-right">{{ $registration->event->title }}</span>
                        </div>
                        <div class="flex justify-between gap-2 border-b border-slate-300 pb-2">
                            <span class="text-xs font-black uppercase tracking-wider text-slate-500">Attendee</span>
                            <span class="font-bold text-slate-900 text-right">{{ $registration->full_name }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-xs font-black uppercase tracking-wider text-slate-500">Reference</span>
                            <span class="font-mono font-bold text-indigo-700">{{ $registration->reference_code }}</span>
                        </div>
                    </div>
                @else
                    <div class="w-16 h-16 bg-rose-50 border-2 border-slate-900 text-rose-700 flex items-center justify-center mx-auto mb-5 shadow-[4px_4px_0px_0px_#0f172a]">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                    <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tight mb-2">Invalid or Unapproved Pass</h1>
                    <p class="text-sm text-slate-600 mb-6">
                        This pass token is not valid or has not been approved by the organizer.
                    </p>
                @endif

                <a href="{{ route('scanner.login') }}" class="inline-flex items-center justify-center w-full sm:w-auto px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black uppercase tracking-widest border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] transition-colors">
                    Gate Staff Scanner Login
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
