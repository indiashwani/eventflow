@extends('layouts.app')

@section('title', 'Email Verified — '.$registration->event->title)

@section('content')
<div class="max-w-lg mx-auto my-12 px-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 text-center">
        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto text-xl font-black">&#10003;</div>
        <h2 class="text-2xl font-extrabold text-slate-900 mt-4">Email Verified!</h2>
        <p class="text-sm text-slate-600 mt-2">
            Thank you, <strong>{{ $registration->full_name }}</strong>. Your registration (<code>{{ $registration->reference_code }}</code>) is confirmed and sent for organizer approval. Your QR Pass will arrive by email as soon as approved.
        </p>
    </div>
</div>
@endsection
