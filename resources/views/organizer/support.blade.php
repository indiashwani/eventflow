@extends('layouts.dashboard')

@section('page_title', 'Support & Helpdesk')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="font-extrabold text-slate-900 mb-4">Submit Support Request</h2>
        <form method="POST" action="{{ route('organizer.support.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Subject</label>
                <input type="text" name="subject" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Category</label>
                    <select name="category" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option>Billing &amp; Plan</option>
                        <option>QR &amp; Scanner</option>
                        <option>Email Delivery</option>
                        <option>General</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Priority</label>
                    <select name="priority" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High (Event Day)</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Message</label>
                <textarea name="message" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm"></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 text-white font-bold text-sm">Create Ticket</button>
        </form>
    </div>

    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-3">
        <h2 class="font-extrabold text-slate-900">Your Support Tickets</h2>
        @forelse($tickets as $ticket)
            <div class="rounded-xl border border-slate-200 p-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-sm text-slate-900">{{ $ticket->subject }}</h3>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700">{{ strtoupper($ticket->status) }}</span>
                </div>
                <p class="text-xs text-slate-600 mt-1">{{ $ticket->message }}</p>
                @if($ticket->admin_reply)
                    <div class="mt-3 rounded-lg bg-indigo-50 p-3 text-xs text-indigo-900">
                        <strong>Admin Reply:</strong> {{ $ticket->admin_reply }}
                    </div>
                @endif
            </div>
        @empty
            <p class="text-sm text-slate-500">No support tickets submitted.</p>
        @endforelse
    </div>
</div>
@endsection
