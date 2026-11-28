<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\PaymentTransaction;
use App\Models\Plan;
use App\Models\Setting;
use App\Models\Subscription;
use App\Services\AuditLogger;
use App\Services\PricingCalculatorService;
use App\Services\QuotaService;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class BillingController extends Controller
{
    public function index(Request $request, QuotaService $quotaService, RazorpayService $razorpayService)
    {
        $organization = $request->user()->organization;
        $subscription = $quotaService->getActiveSubscription($organization);
        $approvedUsed = $quotaService->approvedVisitorCount($organization);

        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();
        $transactions = PaymentTransaction::with('plan')->latest('id')->get();
        $razorpayConfigured = $razorpayService->isConfigured();
        $razorpayKeyId = $razorpayService->keyId();
        $gstPercent = (float) Setting::getValue('gst_percentage', 0);

        return view('organizer.billing.index', compact(
            'organization',
            'subscription',
            'approvedUsed',
            'plans',
            'transactions',
            'razorpayConfigured',
            'razorpayKeyId',
            'gstPercent'
        ));
    }

    public function createOrder(
        Request $request,
        PricingCalculatorService $calculator,
        RazorpayService $razorpayService
    ) {
        $organization = $request->user()->organization;

        $validated = $request->validate([
            'plan_id' => ['required', 'integer', 'exists:plans,id'],
            'extra_blocks' => ['nullable', 'integer', 'min:0', 'max:100'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'mode' => ['nullable', 'in:razorpay,sandbox'],
        ]);

        $plan = Plan::where('is_active', true)->findOrFail($validated['plan_id']);

        if ($plan->is_trial) {
            $alreadyHadTrial = Subscription::withoutGlobalScope('organization')
                ->where('organization_id', $organization->id)
                ->where('is_trial', true)
                ->exists();

            if ($alreadyHadTrial) {
                return response()->json(['message' => 'Free trial can only be activated once per organization.'], 422);
            }

            $retentionDays = (int) Setting::getValue('trial_retention_days', $plan->validity_days ?: 5);
            $maxVisitors = (int) Setting::getValue('trial_max_visitors', $plan->base_visitor_limit ?: 10);

            Subscription::withoutGlobalScope('organization')->create([
                'organization_id' => $organization->id,
                'plan_id' => $plan->id,
                'extra_blocks' => 0,
                'total_visitor_quota' => $maxVisitors,
                'used_visitors' => 0,
                'amount_paid' => 0,
                'status' => 'active',
                'is_trial' => true,
                'starts_at' => now(),
                'expires_at' => now()->addDays($retentionDays),
                'trial_ends_at' => now()->addDays($retentionDays),
            ]);

            return response()->json(['activated' => true, 'redirect' => route('organizer.billing')]);
        }

        $coupon = null;
        if (! empty($validated['coupon_code'])) {
            $coupon = Coupon::where('code', strtoupper(trim($validated['coupon_code'])))->first();
        }

        $pricing = $calculator->calculate($plan, (int) ($validated['extra_blocks'] ?? 0), $coupon);
        $invoiceNumber = 'INV-'.now()->format('Ym').'-'.strtoupper(Str::random(6));

        // If Razorpay is configured and not explicitly using sandbox fallback
        if ($razorpayService->isConfigured() && ($validated['mode'] ?? 'razorpay') === 'razorpay') {
            try {
                $order = $razorpayService->createOrder($pricing['final_total'], $invoiceNumber, [
                    'organization_id' => $organization->id,
                    'plan_id' => $plan->id,
                    'extra_blocks' => $pricing['extra_blocks'],
                ]);

                $tx = PaymentTransaction::create([
                    'organization_id' => $organization->id,
                    'plan_id' => $plan->id,
                    'extra_blocks' => $pricing['extra_blocks'],
                    'gateway' => 'razorpay',
                    'invoice_number' => $invoiceNumber,
                    'razorpay_order_id' => $order['id'],
                    'amount' => $pricing['subtotal'],
                    'gst_amount' => $pricing['gst_amount'],
                    'discount_amount' => $pricing['discount_amount'],
                    'total_amount' => $pricing['final_total'],
                    'coupon_code' => $coupon?->code,
                    'currency' => 'INR',
                    'status' => 'created',
                ]);

                return response()->json([
                    'gateway' => 'razorpay',
                    'key_id' => $razorpayService->keyId(),
                    'order_id' => $order['id'],
                    'amount_paise' => (int) round($pricing['final_total'] * 100),
                    'transaction_id' => $tx->id,
                    'pricing' => $pricing,
                    'org_name' => $organization->name,
                    'user_email' => $request->user()->email,
                    'user_phone' => $request->user()->phone,
                ]);
            } catch (Throwable $e) {
                return response()->json(['message' => $e->getMessage()], 500);
            }
        }

        // Sandbox test order when Razorpay API keys are not yet configured in Super Admin
        $sandboxOrderId = 'order_sandbox_'.Str::random(12);
        $tx = PaymentTransaction::create([
            'organization_id' => $organization->id,
            'plan_id' => $plan->id,
            'extra_blocks' => $pricing['extra_blocks'],
            'gateway' => 'manual',
            'invoice_number' => $invoiceNumber,
            'razorpay_order_id' => $sandboxOrderId,
            'amount' => $pricing['subtotal'],
            'gst_amount' => $pricing['gst_amount'],
            'discount_amount' => $pricing['discount_amount'],
            'total_amount' => $pricing['final_total'],
            'coupon_code' => $coupon?->code,
            'currency' => 'INR',
            'status' => 'created',
        ]);

        return response()->json([
            'gateway' => 'sandbox',
            'order_id' => $sandboxOrderId,
            'transaction_id' => $tx->id,
            'pricing' => $pricing,
        ]);
    }

    public function verifyPayment(
        Request $request,
        RazorpayService $razorpayService,
        PricingCalculatorService $calculator,
        QuotaService $quotaService
    ) {
        $organization = $request->user()->organization;
        $validated = $request->validate([
            'transaction_id' => ['required', 'integer'],
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_payment_id' => ['nullable', 'string'],
            'razorpay_signature' => ['nullable', 'string'],
        ]);

        $tx = PaymentTransaction::where('organization_id', $organization->id)
            ->findOrFail($validated['transaction_id']);

        if ($tx->gateway === 'razorpay') {
            $ok = $razorpayService->verifyCheckoutSignature(
                $validated['razorpay_order_id'],
                (string) ($validated['razorpay_payment_id'] ?? ''),
                (string) ($validated['razorpay_signature'] ?? '')
            );

            if (! $ok) {
                $tx->update(['status' => 'failed']);
                return response()->json(['message' => 'Payment signature verification failed.'], 422);
            }
        }

        DB::transaction(function () use ($tx, $validated, $calculator, $quotaService) {
            /** @var PaymentTransaction $lockedTx */
            $lockedTx = PaymentTransaction::withoutGlobalScope('organization')
                ->with(['plan', 'organization'])
                ->lockForUpdate()
                ->findOrFail($tx->id);

            if ($lockedTx->status === 'captured') {
                return;
            }

            $pricing = $calculator->calculate($lockedTx->plan, $lockedTx->extra_blocks);

            Subscription::withoutGlobalScope('organization')
                ->where('organization_id', $lockedTx->organization_id)
                ->where('status', 'active')
                ->update(['status' => 'expired']);

            $approvedUsed = $quotaService->approvedVisitorCount($lockedTx->organization);

            $subscription = Subscription::withoutGlobalScope('organization')->create([
                'organization_id' => $lockedTx->organization_id,
                'plan_id' => $lockedTx->plan_id,
                'extra_blocks' => $lockedTx->extra_blocks,
                'total_visitor_quota' => $pricing['total_visitors'],
                'used_visitors' => $approvedUsed,
                'amount_paid' => $lockedTx->total_amount,
                'gst_amount' => $lockedTx->gst_amount,
                'discount_amount' => $lockedTx->discount_amount,
                'coupon_code' => $lockedTx->coupon_code,
                'payment_gateway_id' => $validated['razorpay_payment_id'] ?? ('pay_sandbox_'.Str::random(10)),
                'status' => 'active',
                'is_trial' => false,
                'starts_at' => now(),
                'expires_at' => now()->addDays($lockedTx->plan->validity_days ?: 30),
            ]);

            if ($lockedTx->coupon_code) {
                Coupon::where('code', $lockedTx->coupon_code)->increment('used_count');
            }

            $lockedTx->update([
                'subscription_id' => $subscription->id,
                'razorpay_payment_id' => $validated['razorpay_payment_id'] ?? 'sandbox_captured',
                'razorpay_signature' => $validated['razorpay_signature'] ?? 'sandbox',
                'status' => 'captured',
                'paid_at' => now(),
            ]);

            AuditLogger::log('subscription.activated', $subscription, [
                'plan' => $lockedTx->plan->name,
                'quota' => $pricing['total_visitors'],
                'amount' => $lockedTx->total_amount,
            ], $lockedTx->organization_id);
        });

        return response()->json([
            'success' => true,
            'redirect' => route('organizer.billing'),
        ]);
    }
}
