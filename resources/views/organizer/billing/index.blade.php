@extends('layouts.dashboard')

@section('page_title', 'Subscription Plans, "+" Scaling & Billing')

@section('content')
<div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-5 flex flex-wrap items-center justify-between gap-4">
    <div>
        <p class="text-[11px] font-black uppercase tracking-widest text-slate-500">Current Subscription</p>
        <p class="text-lg font-black uppercase text-slate-900 mt-0.5">
            {{ $subscription ? $subscription->plan->name : 'Expired / No Active Plan' }}
            @if($subscription)
                <span class="text-sm font-black text-indigo-600 ml-2">({{ number_format($approvedUsed) }} / {{ number_format($subscription->total_visitor_quota) }} Visitors Used)</span>
            @endif
        </p>
        @if($subscription)
            <p class="text-xs font-semibold text-slate-600 mt-0.5">Valid till: {{ $subscription->effectiveEndDate()?->format('d M Y, h:i A') }}</p>
        @endif
    </div>
    <span class="px-3 py-1.5 border-2 border-slate-900 text-[11px] font-black uppercase {{ $razorpayConfigured ? 'bg-emerald-600 text-white' : 'bg-amber-300 text-slate-950' }}">
        {{ $razorpayConfigured ? 'Razorpay Live Checkout Active' : 'Sandbox Test Checkout Mode' }}
    </span>
</div>

<!-- Plan Cards with '+' Capacity Scaling -->
<div x-data="billingCheckout()" class="space-y-6">
    <div class="bg-white border-2 border-slate-900 p-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <input type="text" x-model="couponCode" placeholder="COUPON CODE (E.G. LAUNCH10)" class="border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs font-black uppercase">
            <span class="text-xs font-bold text-slate-600">GST ({{ $gstPercent }}%) applied automatically at checkout.</span>
        </div>
        <p x-show="statusMsg" x-text="statusMsg" class="text-xs font-black uppercase text-indigo-600"></p>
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
                 class="border-2 border-slate-900 p-6 flex flex-col justify-between {{ $plan->is_featured ? 'bg-indigo-50 shadow-[8px_8px_0px_0px_#4f46e5]' : 'bg-white shadow-[6px_6px_0px_0px_#0f172a]' }}">
                <div>
                    <h3 class="text-lg font-black uppercase text-slate-900">{{ $plan->name }}</h3>
                    <p class="text-xs font-medium text-slate-600 mt-1">{{ $plan->description }}</p>

                    <div class="mt-4 pb-4 border-b-2 border-slate-200">
                        <p class="text-3xl font-black text-slate-900">&#8377;<span x-text="totalPrice.toLocaleString('en-IN')"></span></p>
                        <p class="text-xs font-black uppercase text-indigo-700 mt-1"><span x-text="totalVisitors.toLocaleString('en-IN')"></span> Visitors &bull; {{ $plan->validity_days }} Days</p>
                    </div>

                    @if(!$plan->is_trial && $plan->increment_step > 0)
                        <div class="mt-4 p-3 bg-slate-100 border-2 border-slate-900">
                            <p class="text-[11px] font-black text-slate-800 mb-2">
                                +{{ number_format($plan->increment_step) }} Visitors = &#8377;{{ number_format($plan->addon_block_price) }}
                            </p>
                            <div class="flex items-center justify-between bg-white border-2 border-slate-900 p-1">
                                <button type="button" @click="if(extraBlocks > 0) extraBlocks--" class="w-8 h-8 bg-slate-200 font-black">-</button>
                                <span class="text-xs font-black" x-text="extraBlocks + ' block(s)'"></span>
                                <button type="button" @click="if(extraBlocks < maxBlocks) extraBlocks++" class="w-8 h-8 bg-indigo-600 text-white font-black">+</button>
                            </div>
                        </div>
                    @endif
                </div>

                <button type="button"
                        @click="checkout({{ $plan->id }}, extraBlocks)"
                        class="mt-6 w-full py-3 border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a] font-black text-xs uppercase tracking-wider text-white {{ $plan->is_featured ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-slate-900 hover:bg-indigo-600' }}">
                    {{ $plan->is_trial ? 'Activate Free Trial' : 'Pay & Activate 30 Days' }}
                </button>
            </div>
        @endforeach
    </div>
</div>

<!-- Transactions -->
<div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] overflow-hidden">
    <div class="px-5 py-4 bg-slate-900 text-white border-b-2 border-slate-900"><h3 class="font-black uppercase tracking-wider text-xs">Payment &amp; Invoice History</h3></div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-100 border-b-2 border-slate-900 text-[11px] font-black uppercase text-slate-700">
                <tr><th class="px-5 py-3">Invoice</th><th class="px-5 py-3">Plan</th><th class="px-5 py-3">Amount</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Date</th></tr>
            </thead>
            <tbody class="divide-y-2 divide-slate-200">
                @forelse($transactions as $tx)
                    <tr>
                        <td class="px-5 py-3 font-mono text-xs font-black">{{ $tx->invoice_number }}</td>
                        <td class="px-5 py-3 font-bold">{{ $tx->plan?->name }} (+{{ $tx->extra_blocks }} blocks)</td>
                        <td class="px-5 py-3 font-black">&#8377;{{ number_format($tx->total_amount, 2) }}</td>
                        <td class="px-5 py-3"><span class="px-2.5 py-0.5 border border-slate-900 text-[10px] font-black uppercase {{ $tx->status === 'captured' ? 'bg-emerald-100 text-emerald-900' : 'bg-slate-100 text-slate-700' }}">{{ $tx->status }}</span></td>
                        <td class="px-5 py-3 text-xs font-semibold text-slate-600">{{ $tx->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center font-bold text-slate-500">No transactions recorded yet.</td></tr>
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
