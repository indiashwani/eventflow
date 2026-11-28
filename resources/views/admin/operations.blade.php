@extends('layouts.dashboard')

@section('page_title', 'Coupons, Support Tickets & Audit Logs')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <!-- Coupons -->
    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <h2 class="font-extrabold text-slate-900">Discount Coupons</h2>
        <form method="POST" action="{{ route('admin.coupons.store') }}" class="grid grid-cols-2 gap-3 text-xs">
            @csrf
            <input type="text" name="code" placeholder="CODE (e.g. LAUNCH20)" required class="rounded-lg border border-slate-300 px-3 py-2 uppercase">
            <select name="discount_type" class="rounded-lg border border-slate-300 px-3 py-2">
                <option value="percent">Percent (%)</option>
                <option value="fixed">Fixed (&#8377;)</option>
            </select>
            <input type="number" step="0.01" name="discount_value" placeholder="Value" required class="rounded-lg border border-slate-300 px-3 py-2">
            <input type="number" name="max_uses" placeholder="Max Uses (optional)" class="rounded-lg border border-slate-300 px-3 py-2">
            <button type="submit" class="col-span-2 py-2 rounded-xl bg-indigo-600 text-white font-bold">Create Coupon</button>
        </form>

        <div class="divide-y divide-slate-100 text-xs pt-2">
            @foreach($coupons as $c)
                <div class="py-2 flex justify-between">
                    <span class="font-mono font-bold">{{ $c->code }}</span>
                    <span>{{ $c->discount_type === 'percent' ? $c->discount_value.'%' : '₹'.$c->discount_value }} (Used: {{ $c->used_count }})</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Support Tickets -->
    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <h2 class="font-extrabold text-slate-900">Organizer Support Tickets</h2>
        @forelse($tickets as $ticket)
            <form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}" class="rounded-xl border border-slate-200 p-4 space-y-2 text-xs">
                @csrf
                <div class="flex justify-between font-bold">
                    <span>{{ $ticket->subject }} ({{ $ticket->organization?->name }})</span>
                    <select name="status" class="rounded border border-slate-300 px-2 py-0.5">
                        @foreach(['open','in_progress','resolved','closed'] as $st)
                            <option value="{{ $st }}" {{ $ticket->status === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <p class="text-slate-600">{{ $ticket->message }}</p>
                <div class="flex gap-2">
                    <input type="text" name="admin_reply" value="{{ $ticket->admin_reply }}" placeholder="Reply to organizer..." required class="flex-1 rounded-lg border border-slate-300 px-3 py-1.5">
                    <button class="px-3 py-1.5 rounded-lg bg-slate-900 text-white font-bold">Update</button>
                </div>
            </form>
        @empty
            <p class="text-sm text-slate-500">No support tickets.</p>
        @endforelse
    </div>
</div>
@endsection
