@extends('layouts.app')

@section('title', 'Registration Received — '.$event->title)

@section('content')
<div class="max-w-xl mx-auto my-12 px-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 text-center">
        <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto text-2xl font-black">&#10003;</div>
        <h2 class="text-2xl font-extrabold text-slate-900 mt-4">Registration Received!</h2>
        <p class="mt-2 inline-block px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
            Reference ID: {{ $registration->reference_code }}
        </p>

        <p class="mt-4 text-sm text-slate-600 leading-relaxed">
            @if($registration->status === 'approved')
                Your registration is <strong>Approved</strong>! Your official Invitation Email &amp; PDF QR Pass have been queued for delivery to <strong>{{ $registration->email }}</strong>.
            @elseif($event->require_visitor_email_verification)
                Please check <strong>{{ $registration->email }}</strong> and click the verification link first. Once verified, the organizer will review and send your QR Pass.
            @else
                {{ $event->confirmation_message ?: 'Your registration has been received. After approval by the organizer, your official QR Pass will be emailed to you.' }}
            @endif
        </p>

        <div class="mt-6 flex flex-wrap justify-center gap-3">
            @if($registration->status === 'approved')
                <a href="{{ \Illuminate\Support\Facades\URL::signedRoute('public.ticket.view', ['registration' => $registration->id]) }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold hover:bg-indigo-700">
                    View Digital QR Pass
                </a>
            @endif
            <a href="{{ route('public.organizer', $organization->slug) }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200">
                Back to {{ $organization->name }}
            </a>
        </div>
    </div>
</div>
@endsection
