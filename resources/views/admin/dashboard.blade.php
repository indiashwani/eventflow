@extends('layouts.dashboard')

@section('page_title', 'Super Admin Control Center')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <p class="text-xs font-semibold text-slate-500">Total Revenue</p>
        <p class="text-2xl font-black text-slate-900 mt-1">&#8377;{{ number_format($stats['total_revenue'], 2) }}</p>
        <p class="text-xs text-emerald-600 font-semibold mt-1">This Month: &#8377;{{ number_format($stats['monthly_revenue'], 2) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <p class="text-xs font-semibold text-slate-500">Organizers &amp; Subscriptions</p>
        <p class="text-2xl font-black text-slate-900 mt-1">{{ $stats['organizers'] }}</p>
        <p class="text-xs text-indigo-600 font-semibold mt-1">{{ $stats['active_subscriptions'] }} Paid &bull; {{ $stats['active_trials'] }} Trials</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <p class="text-xs font-semibold text-slate-500">Events &amp; Visitors</p>
        <p class="text-2xl font-black text-slate-900 mt-1">{{ $stats['events'] }} Events</p>
        <p class="text-xs text-slate-600 mt-1">{{ $stats['approved'] }} Approved / {{ $stats['checked_in'] }} Checked-In</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <p class="text-xs font-semibold text-slate-500">Email Delivery</p>
        <p class="text-2xl font-black text-emerald-600 mt-1">{{ $stats['emails_sent'] }} Sent</p>
        <p class="text-xs text-rose-600 font-semibold mt-1">{{ $stats['emails_failed'] }} Failed</p>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200"><h2 class="font-bold text-slate-900">Recent Payment Transactions</h2></div>
        <div class="divide-y divide-slate-100 text-xs">
            @forelse($recentTransactions as $tx)
                <div class="px-5 py-3 flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-900">{{ $tx->organization?->name }} — {{ $tx->plan?->name }}</p>
                        <p class="text-slate-500">{{ $tx->invoice_number }} &bull; {{ $tx->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-black">&#8377;{{ number_format($tx->total_amount, 2) }}</p>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $tx->status === 'captured' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ strtoupper($tx->status) }}</span>
                    </div>
                </div>
            @empty
                <p class="px-5 py-6 text-center text-slate-500">No payments yet.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200"><h2 class="font-bold text-slate-900">System Audit Logs</h2></div>
        <div class="divide-y divide-slate-100 text-xs">
            @forelse($recentAudits as $audit)
                <div class="px-5 py-3 flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-800">{{ $audit->action }}</p>
                        <p class="text-slate-500">{{ $audit->user?->email ?? 'System / Cron' }}</p>
                    </div>
                    <span class="text-slate-400">{{ $audit->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <p class="px-5 py-6 text-center text-slate-500">No audit entries yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
