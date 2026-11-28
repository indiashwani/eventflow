@extends('layouts.dashboard')

@section('page_title', 'Subscription Plans, "+" Scaling & Billing')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-xs font-bold uppercase text-slate-400">Current Subscription</p>
        <p class="text-lg font-extrabold text-slate-900 mt-0.5">
            {{ $subscription ? $subscription->plan->name : 'Expired / No Active Plan' }}
            @if($subscription)
                <span class="text-sm font-semibold text-indigo-600 ml-2">({{ number_format($approvedUsed) }} / {{ number_format($subscription->total_visitor_quota) }} Visitors Used)</span>
            @endif
        </p>
        @if($subscription)
            <p class="text-xs text-slate-500 mt-0.5">Valid till: {{ $subscription->effectiveEndDate()?->format('d M Y, h:i A') }}</p>
        @endif
    </div>
    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $razorpayConfigured ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
        {{ $razorpayConfigured ? 'Razorpay Live Checkout Active' : 'Sandbox Test Checkout Mode (Configure Razorpay in Super Admin)' }}
    </span>
</div>

<!-- Plan Cards with '+' Capacity Scaling -->
<div x-data="billingCheckout()" class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <input type="text" x-model="couponCode" placeholder="Optional Coupon Code (e.g. LAUNCH10)" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm uppercase">
            <span class="text-xs text-slate-500">GST ({{ $gstPercent }}%) applied automatically at checkout.</span>
        </div>
        <p x-show="statusMsg" x-text="statusMsg" class="text-xs font-bold text-indigo-600"></p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($plans as $plan)
            <div x-data="{
                    extraBlocks: 0,
                    baseLimit: {{ (int) $plan->base_visitor_limit }},
                    basePrice: {{ (float) $plan->base_price }},
                    step: {{ (int) $plan->increment_step }},
                    addonPrice: {{ (float) $plan->addon_block_price }},
                    maxBlocks: {{ (int) $plan->max_extra_blocks }},
                    get totalVisitors() { return this.baseLimit + (this.extraBlocks * this.step); },
                    get totalPrice() { return this.basePrice + (this.extraBlocks * this.addonPrice); }
                 }"
                 class="bg-white rounded-2xl border {{ $plan->is_featured ? 'border-indigo-600 ring-2 ring-indigo-600/20' : 'border-slate-200' }} p-6 flex flex-col justify-between shadow-sm">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">{{ $plan->name }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $plan->description }}</p>

                    <div class="mt-4">
                        <p class="text-3xl font-black text-slate-900">&#8377;<span x-text="totalPrice.toLocaleString('en-IN')"></span></p>
                        <p class="text-xs font-bold text-indigo-600 mt-1"><span x-text="totalVisitors.toLocaleString('en-IN')"></span> Visitors &bull; {{ $plan->validity_days }} Days</p>
                    </div>

                    @if(!$plan->is_trial && $plan->increment_step > 0)
                        <div class="mt-4 p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <p class="text-[11px] font-bold text-slate-600 mb-2">
                                +{{ number_format($plan->increment_step) }} Visitors Block = &#8377;{{ number_format($plan->addon_block_price) }}
                            </p>
                            <div class="flex items-center justify-between bg-white rounded-lg border border-slate-300 p-1">
                                <button type="button" @click="if(extraBlocks > 0) extraBlocks--" class="w-8 h-8 rounded bg-slate-100 font-bold">-</button>
                                <span class="text-xs font-bold" x-text="extraBlocks + ' extra block(s)'"></span>
                                <button type="button" @click="if(extraBlocks < maxBlocks) extraBlocks++" class="w-8 h-8 rounded bg-indigo-600 text-white font-bold">+</button>
                            </div>
                        </div>
                    @endif
                </div>

                <button type="button"
                        @click="checkout({{ $plan->id }}, extraBlocks)"
                        class="mt-6 w-full py-2.5 rounded-xl font-bold text-sm text-white {{ $plan->is_featured ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-slate-900 hover:bg-slate-800' }}">
                    {{ $plan->is_trial ? 'Activate Free Trial' : 'Pay & Activate 30 Days' }}
                </button>
            </div>
        @endforeach
    </div>
</div>

<!-- Transactions -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200"><h3 class="font-bold text-slate-900">Payment &amp; Invoice History</h3></div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr><th class="px-5 py-3">Invoice</th><th class="px-5 py-3">Plan</th><th class="px-5 py-3">Amount</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Date</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transactions as $tx)
                    <tr>
                        <td class="px-5 py-3 font-mono text-xs font-bold">{{ $tx->invoice_number }}</td>
                        <td class="px-5 py-3">{{ $tx->plan?->name }} (+{{ $tx->extra_blocks }} blocks)</td>
                        <td class="px-5 py-3 font-bold">&#8377;{{ number_format($tx->total_amount, 2) }}</td>
                        <td class="px-5 py-3"><span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $tx->status === 'captured' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ strtoupper($tx->status) }}</span></td>
                        <td class="px-5 py-3 text-xs text-slate-500">{{ $tx->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-6 text-center text-slate-500">No transactions recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($razorpayConfigured)
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
@endif
<script>
function billingCheckout() {
    return {
        couponCode: '',
        statusMsg: '',
        async checkout(planId, extraBlocks) {
            this.statusMsg = 'Preparing checkout...';
            const res = await fetch('{{ route('organizer.billing.order') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ plan_id: planId, extra_blocks: extraBlocks, coupon_code: this.couponCode })
            });
            const data = await res.json();
            if (!res.ok) {
                this.statusMsg = data.message || 'Unable to start checkout.';
                return;
            }
            if (data.activated) {
                window.location.href = data.redirect;
                return;
            }
            if (data.gateway === 'razorpay' && window.Razorpay) {
                const rzp = new Razorpay({
                    key: data.key_id,
                    amount: data.amount_paise,
                    currency: 'INR',
                    name: data.org_name,
                    description: data.pricing.plan_name + ' (' + data.pricing.total_visitors + ' Visitors)',
                    order_id: data.order_id,
                    prefill: { email: data.user_email, contact: data.user_phone },
                    handler: async (resp) => {
                        await this.verify(data.transaction_id, resp.razorpay_order_id, resp.razorpay_payment_id, resp.razorpay_signature);
                    }
                });
                rzp.open();
            } else {
                await this.verify(data.transaction_id, data.order_id, 'pay_sandbox_' + Date.now(), 'sandbox');
            }
        },
        async verify(txId, orderId, paymentId, signature) {
            this.statusMsg = 'Verifying payment & activating plan...';
            const res = await fetch('{{ route('organizer.billing.verify') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    transaction_id: txId,
                    razorpay_order_id: orderId,
                    razorpay_payment_id: paymentId,
                    razorpay_signature: signature
                })
            });
            const out = await res.json();
            if (out.success) {
                window.location.href = out.redirect;
            } else {
                this.statusMsg = out.message || 'Verification failed.';
            }
        }
    }
}
</script>
@endsection
