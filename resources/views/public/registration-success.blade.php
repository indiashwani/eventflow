@extends('layouts.app')

@section('title', 'Registration Received — '.$event->title)

@section('content')
<div class="max-w-xl mx-auto my-12 px-4">
    <div class="bg-white border-2 border-slate-900 shadow-[8px_8px_0px_0px_#059669] p-8 text-center">
        <div class="w-14 h-14 bg-emerald-600 text-white border-2 border-slate-900 flex items-center justify-center mx-auto text-2xl font-black">&#10003;</div>
        <h2 class="text-2xl font-black uppercase text-slate-900 mt-4">Registration Received!</h2>
        <p class="mt-3 inline-block px-3.5 py-1 bg-slate-900 text-white text-xs font-mono font-black">
            Reference ID: {{ $registration->reference_code }}
        </p>

        <p class="mt-4 text-sm font-medium text-slate-700 leading-relaxed">
            @if($registration->status === 'approved')
                Your registration is <strong>Approved</strong>! Your official Invitation Email &amp; PDF QR Pass have been delivered to <strong>{{ $registration->email }}</strong>.
            @elseif($event->require_visitor_email_verification)
                Please check <strong>{{ $registration->email }}</strong> and click the verification link first. Once verified, the organizer will review and send your QR Pass.
            @else
                {{ $event->confirmation_message ?: 'Your registration has been received. After approval by the organizer, your official QR Pass will be emailed to you.' }}
            @endif
        </p>

        <div class="mt-6 flex flex-wrap justify-center gap-3">
            @if($registration->status === 'approved')
                <a href="{{ \Illuminate\Support\Facades\URL::signedRoute('public.ticket.view', ['registration' => $registration->id]) }}" class="px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] text-xs font-black uppercase">
                    View Digital QR Pass
                </a>
            @endif
            <a href="{{ route('public.organizer', $organization->slug) }}" class="px-5 py-3 bg-white hover:bg-slate-100 text-slate-900 border-2 border-slate-900 text-xs font-black uppercase">
                Back to {{ $organization->name }}
            </a>
        </div>
    </div>
</div>
@endsection
