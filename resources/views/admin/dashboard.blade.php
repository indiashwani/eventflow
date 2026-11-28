@extends('layouts.dashboard')

@section('page_title', 'Super Admin Control Center')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white border-2 border-slate-900 shadow-[5px_5px_0px_0px_#0f172a] p-5">
        <p class="text-[11px] font-black uppercase text-slate-500">Total Revenue</p>
        <p class="text-3xl font-black text-slate-900 mt-1">&#8377;{{ number_format($stats['total_revenue'], 2) }}</p>
        <p class="text-xs text-emerald-700 font-black uppercase mt-2">This Month: &#8377;{{ number_format($stats['monthly_revenue'], 2) }}</p>
    </div>
    <div class="bg-white border-2 border-slate-900 shadow-[5px_5px_0px_0px_#4f46e5] p-5">
        <p class="text-[11px] font-black uppercase text-slate-500">Organizers &amp; Subscriptions</p>
        <p class="text-3xl font-black text-slate-900 mt-1">{{ $stats['organizers'] }}</p>
        <p class="text-xs text-indigo-700 font-black uppercase mt-2">{{ $stats['active_subscriptions'] }} Paid &bull; {{ $stats['active_trials'] }} Trials</p>
    </div>
    <div class="bg-white border-2 border-slate-900 shadow-[5px_5px_0px_0px_#0f172a] p-5">
        <p class="text-[11px] font-black uppercase text-slate-500">Events &amp; Visitors</p>
        <p class="text-3xl font-black text-slate-900 mt-1">{{ $stats['events'] }} Events</p>
        <p class="text-xs text-slate-700 font-bold mt-2">{{ $stats['approved'] }} Approved / {{ $stats['checked_in'] }} Checked-In</p>
    </div>
    <div class="bg-white border-2 border-slate-900 shadow-[5px_5px_0px_0px_#059669] p-5">
        <p class="text-[11px] font-black uppercase text-slate-500">Email Delivery</p>
        <p class="text-3xl font-black text-emerald-700 mt-1">{{ $stats['emails_sent'] }} Sent</p>
        <p class="text-xs text-rose-700 font-black uppercase mt-2">{{ $stats['emails_failed'] }} Failed</p>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] overflow-hidden">
        <div class="px-5 py-4 bg-slate-900 text-white border-b-2 border-slate-900"><h2 class="font-black uppercase tracking-wider text-xs">Recent Payment Transactions</h2></div>
        <div class="divide-y-2 divide-slate-200 text-xs">
            @forelse($recentTransactions as $tx)
                <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-black text-slate-900">{{ $tx->organization?->name }} — {{ $tx->plan?->name }}</p>
                        <p class="text-slate-500 font-semibold">{{ $tx->invoice_number }} &bull; {{ $tx->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="font-black text-sm">&#8377;{{ number_format($tx->total_amount, 2) }}</p>
                        <span class="px-2 py-0.5 border border-slate-900 text-[10px] font-black uppercase {{ $tx->status === 'captured' ? 'bg-emerald-100 text-emerald-900' : 'bg-slate-100 text-slate-700' }}">{{ $tx->status }}</span>
                    </div>
                </div>
            @empty
                <p class="px-5 py-8 text-center font-bold text-slate-500">No payments yet.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] overflow-hidden">
        <div class="px-5 py-4 bg-slate-900 text-white border-b-2 border-slate-900"><h2 class="font-black uppercase tracking-wider text-xs">System Audit Logs</h2></div>
        <div class="divide-y-2 divide-slate-200 text-xs">
            @forelse($recentAudits as $audit)
                <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-black text-slate-900">{{ $audit->action }}</p>
                        <p class="text-slate-500 font-semibold">{{ $audit->user?->email ?? 'System / Cron' }}</p>
                    </div>
                    <span class="text-slate-500 font-bold shrink-0">{{ $audit->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <p class="px-5 py-8 text-center font-bold text-slate-500">No audit entries yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
