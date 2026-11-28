@extends('layouts.app')

@section('title', 'Pass Verification — EventFlow')

@section('content')
<div class="max-w-md mx-auto my-12 px-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 text-center">
        @if($registration && $registration->status === 'approved')
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto font-black text-xl">&#10003;</div>
            <h2 class="text-xl font-extrabold text-slate-900 mt-4">Valid Event Pass</h2>
            <p class="text-sm text-slate-600 mt-1">{{ $registration->full_name }} &bull; {{ $registration->reference_code }}</p>
            <p class="text-xs text-slate-500 mt-2">Event: {{ $registration->event->title }}</p>
            <p class="text-xs text-indigo-600 font-semibold mt-4">Gate Staff: Please scan this QR inside the Mobile Gate Scanner.</p>
            <a href="{{ route('scanner.login') }}" class="inline-block mt-4 px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">Open Gate Scanner</a>
        @else
            <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center mx-auto font-black text-xl">!</div>
            <h2 class="text-xl font-extrabold text-slate-900 mt-4">Invalid or Revoked Pass</h2>
            <p class="text-sm text-slate-600 mt-2">This QR code could not be verified as an active event pass.</p>
        @endif
    </div>
</div>
@endsection
