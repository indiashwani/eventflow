@extends('layouts.dashboard')

@section('page_title', 'Support & Helpdesk')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6">
        <h2 class="text-lg font-black uppercase tracking-tight text-slate-900 mb-4 pb-3 border-b-2 border-slate-200">Submit Support Request</h2>
        <form method="POST" action="{{ route('organizer.support.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Subject</label>
                <input type="text" name="subject" required class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Category</label>
                    <select name="category" class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2.5 text-sm font-semibold">
                        <option>Billing &amp; Plan</option>
                        <option>QR &amp; Scanner</option>
                        <option>Email Delivery</option>
                        <option>General</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Priority</label>
                    <select name="priority" class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2.5 text-sm font-semibold">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High (Event Day)</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Message</label>
                <textarea name="message" rows="4" required class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white"></textarea>
            </div>
            <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] font-black text-xs uppercase tracking-wider">Create Ticket</button>
        </form>
    </div>

    <div class="lg:col-span-7 bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6 space-y-4">
        <h2 class="text-lg font-black uppercase tracking-tight text-slate-900 pb-3 border-b-2 border-slate-200">Your Support Tickets</h2>
        @forelse($tickets as $ticket)
            <div class="border-2 border-slate-900 bg-slate-50 p-4 space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="font-black text-sm text-slate-900">{{ $ticket->subject }}</h3>
                    <span class="px-2.5 py-0.5 border border-slate-900 text-[10px] font-black uppercase bg-white text-slate-900">{{ $ticket->status }}</span>
                </div>
                <p class="text-xs text-slate-700 leading-relaxed">{{ $ticket->message }}</p>
                @if($ticket->admin_reply)
                    <div class="mt-2 border-2 border-slate-900 bg-indigo-50 p-3 text-xs text-indigo-950 font-semibold">
                        <strong class="uppercase font-black">Admin Reply:</strong> {{ $ticket->admin_reply }}
                    </div>
                @endif
            </div>
        @empty
            <p class="text-sm font-semibold text-slate-500 py-6 text-center">No support tickets submitted.</p>
        @endforelse
    </div>
</div>
@endsection
