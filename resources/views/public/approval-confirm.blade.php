@extends('layouts.app')

@section('title', 'Confirm Registration Decision — EventFlow')

@section('content')
<div class="max-w-lg mx-auto my-12 px-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $decision === 'approve' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
            SECURE ORGANIZER ACTION
        </span>
        <h2 class="text-2xl font-extrabold text-slate-900 mt-3">
            Confirm {{ ucfirst($decision) }} Registration
        </h2>
        <p class="text-sm text-slate-500 mt-1">For security, please confirm your decision below. This link can only be used once.</p>

        <div class="mt-5 rounded-xl bg-slate-50 border border-slate-200 p-4 space-y-1.5 text-sm">
            <p><strong>Event:</strong> {{ $registration->event->title }}</p>
            <p><strong>Reference ID:</strong> {{ $registration->reference_code }}</p>
            <p><strong>Visitor:</strong> {{ $registration->full_name }}</p>
            <p><strong>Email:</strong> {{ $registration->email }}</p>
            <p><strong>Phone:</strong> {{ $registration->phone }}</p>
            @if($registration->company)<p><strong>Company:</strong> {{ $registration->company }}</p>@endif
        </div>

        <form method="POST" action="{{ route('approval.confirm', $token) }}" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="decision" value="{{ $decision }}">
            @if($decision === 'decline')
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Optional Decline Note</label>
                    <input type="text" name="decline_reason" placeholder="Event capacity full / Invite-only guest list" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            @endif
            <button type="submit" class="w-full py-3 rounded-xl font-bold text-sm text-white {{ $decision === 'approve' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-rose-600 hover:bg-rose-700' }}">
                Confirm &amp; {{ $decision === 'approve' ? 'Approve + Send QR Pass' : 'Decline Visitor' }}
            </button>
        </form>
    </div>
</div>
@endsection
