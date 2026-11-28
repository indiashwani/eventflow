@extends('layouts.dashboard')

@section('page_title', 'Coupons, Support Tickets & Audit Logs')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <!-- Coupons -->
    <div class="lg:col-span-5 bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6 space-y-4">
        <h2 class="font-black uppercase text-slate-900 pb-3 border-b-2 border-slate-200">Discount Coupons</h2>
        <form method="POST" action="{{ route('admin.coupons.store') }}" class="grid grid-cols-2 gap-3 text-xs">
            @csrf
            <input type="text" name="code" placeholder="CODE (e.g. LAUNCH20)" required class="border-2 border-slate-900 bg-slate-50 px-3 py-2 font-black uppercase">
            <select name="discount_type" class="border-2 border-slate-900 bg-slate-50 px-3 py-2 font-semibold">
                <option value="percent">Percent (%)</option>
                <option value="fixed">Fixed (&#8377;)</option>
            </select>
            <input type="number" step="0.01" name="discount_value" placeholder="Value" required class="border-2 border-slate-900 bg-slate-50 px-3 py-2 font-semibold">
            <input type="number" name="max_uses" placeholder="Max Uses (optional)" class="border-2 border-slate-900 bg-slate-50 px-3 py-2 font-semibold">
            <button type="submit" class="col-span-2 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white border-2 border-slate-900 font-black uppercase">Create Coupon</button>
        </form>

        <div class="divide-y-2 divide-slate-200 text-xs pt-2">
            @foreach($coupons as $c)
                <div class="py-2.5 flex justify-between font-bold">
                    <span class="font-mono font-black text-indigo-700">{{ $c->code }}</span>
                    <span>{{ $c->discount_type === 'percent' ? $c->discount_value.'%' : '₹'.$c->discount_value }} (Used: {{ $c->used_count }})</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Support Tickets -->
    <div class="lg:col-span-7 bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6 space-y-4">
        <h2 class="font-black uppercase text-slate-900 pb-3 border-b-2 border-slate-200">Organizer Support Tickets</h2>
        @forelse($tickets as $ticket)
            <form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}" class="border-2 border-slate-900 bg-slate-50 p-4 space-y-3 text-xs">
                @csrf
                <div class="flex flex-wrap justify-between items-center gap-2 font-black">
                    <span>{{ $ticket->subject }} ({{ $ticket->organization?->name }})</span>
                    <select name="status" class="border-2 border-slate-900 bg-white px-2 py-1 text-[11px] font-black uppercase">
                        @foreach(['open','in_progress','resolved','closed'] as $st)
                            <option value="{{ $st }}" {{ $ticket->status === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <p class="text-slate-700 font-medium">{{ $ticket->message }}</p>
                <div class="flex flex-wrap gap-2">
                    <input type="text" name="admin_reply" value="{{ $ticket->admin_reply }}" placeholder="Reply to organizer..." required class="flex-1 min-w-[180px] border-2 border-slate-900 bg-white px-3 py-1.5 font-semibold">
                    <button class="px-4 py-1.5 bg-slate-900 hover:bg-indigo-600 text-white border-2 border-slate-900 font-black uppercase">Update</button>
                </div>
            </form>
        @empty
            <p class="text-sm font-bold text-slate-500 text-center py-6">No support tickets.</p>
        @endforelse
    </div>
</div>
@endsection
