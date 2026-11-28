@extends('layouts.app')

@section('title', ($decision === 'approve' ? 'Confirm Approval' : 'Confirm Decline') . ' — ' . $registration->event->title)

@section('content')
<div class="bg-slate-50 min-h-[75vh] py-12 sm:py-16 px-4">
    <div class="max-w-xl mx-auto">
        <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] overflow-hidden">
            <div class="{{ $decision === 'approve' ? 'bg-emerald-600' : 'bg-rose-600' }} border-b-2 border-slate-900 px-6 py-4 flex items-center justify-between gap-3">
                <span class="text-xs font-black uppercase tracking-widest text-white">
                    Organizer One-Click Decision
                </span>
                <span class="bg-slate-900 text-white text-[11px] font-mono font-bold px-2.5 py-0.5 uppercase tracking-wider">
                    {{ $registration->reference_code }}
                </span>
            </div>

            <div class="p-6 sm:p-8">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight uppercase mb-2">
                    {{ $decision === 'approve' ? 'Approve Attendee Pass?' : 'Decline Registration?' }}
                </h1>
                <p class="text-sm text-slate-600 mb-6">
                    Please confirm this action for <span class="font-bold text-slate-900">{{ $registration->event->title }}</span>.
                </p>

                <div class="bg-slate-50 border-2 border-slate-900 p-4 sm:p-5 mb-6 space-y-2.5 text-sm">
                    <div class="flex flex-wrap justify-between gap-2 border-b border-slate-300 pb-2">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-500">Attendee</span>
                        <span class="font-bold text-slate-900">{{ $registration->full_name }}</span>
                    </div>
                    <div class="flex flex-wrap justify-between gap-2 border-b border-slate-300 pb-2">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-500">Email</span>
                        <span class="font-mono text-xs sm:text-sm text-slate-800 break-all">{{ $registration->email }}</span>
                    </div>
                    @if($registration->organization_name ?? false)
                    <div class="flex flex-wrap justify-between gap-2 border-b border-slate-300 pb-2">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-500">Organization</span>
                        <span class="font-semibold text-slate-800">{{ $registration->organization_name }}</span>
                    </div>
                    @endif
                    <div class="flex flex-wrap justify-between gap-2">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-500">Reference</span>
                        <span class="font-mono font-bold text-indigo-700">{{ $registration->reference_code }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('approval.confirm', $token) }}" class="space-y-5">
                    @csrf
                    <input type="hidden" name="decision" value="{{ $decision }}">

                    @if($decision === 'decline')
                    <div>
                        <label for="decline_reason" class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-2">
                            Reason for Declining (Optional — Included in Notification)
                        </label>
                        <textarea
                            id="decline_reason"
                            name="decline_reason"
                            rows="3"
                            placeholder="e.g., Venue capacity reached for this track..."
                            class="w-full px-3.5 py-2.5 bg-white border-2 border-slate-900 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-600"
                        >{{ old('decline_reason') }}</textarea>
                        @error('decline_reason')
                            <p class="mt-1.5 text-xs font-bold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    @endif

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button type="submit" class="flex-1 px-6 py-3.5 {{ $decision === 'approve' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-rose-600 hover:bg-rose-700' }} text-white text-xs font-black uppercase tracking-widest border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] transition-colors cursor-pointer">
                            {{ $decision === 'approve' ? 'Confirm Approval & Send Ticket' : 'Confirm Decline & Notify' }}
                        </button>
                        <a href="{{ route('organizer.leads.index') }}" class="inline-flex items-center justify-center px-6 py-3.5 bg-white hover:bg-slate-100 text-slate-900 text-xs font-black uppercase tracking-widest border-2 border-slate-900 transition-colors">
                            Open Leads Dashboard
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
