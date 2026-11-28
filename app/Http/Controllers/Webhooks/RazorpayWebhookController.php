<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\PaymentTransaction;
use App\Models\Subscription;
use App\Services\AuditLogger;
use App\Services\PricingCalculatorService;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RazorpayWebhookController extends Controller
{
    public function handle(
        Request $request,
        RazorpayService $razorpayService,
        PricingCalculatorService $calculator
    ): JsonResponse {
        $rawBody = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');

        if (! $razorpayService->verifyWebhookSignature($rawBody, $signature)) {
            return response()->json(['error' => 'Invalid webhook signature'], 401);
        }

        $payload = json_decode($rawBody, true);
        $event = $payload['event'] ?? null;

        if (! in_array($event, ['payment.captured', 'order.paid'], true)) {
            return response()->json(['status' => 'ignored']);
        }

        $paymentEntity = $payload['payload']['payment']['entity'] ?? [];
        $orderId = $paymentEntity['order_id'] ?? null;
        $paymentId = $paymentEntity['id'] ?? null;

        if (! $orderId) {
            return response()->json(['status' => 'missing_order_id'], 400);
        }

        DB::transaction(function () use ($orderId, $paymentId, $payload, $calculator) {
            /** @var PaymentTransaction|null $tx */
            $tx = PaymentTransaction::withoutGlobalScope('organization')
                ->with('plan')
                ->where('razorpay_order_id', $orderId)
                ->lockForUpdate()
                ->first();

            if (! $tx || $tx->status === 'captured') {
                return;
            }

            $pricing = $calculator->calculate($tx->plan, $tx->extra_blocks);

            Subscription::withoutGlobalScope('organization')
                ->where('organization_id', $tx->organization_id)
                ->where('status', 'active')
                ->update(['status' => 'expired']);

            $subscription = Subscription::withoutGlobalScope('organization')->create([
                'organization_id' => $tx->organization_id,
                'plan_id' => $tx->plan_id,
                'extra_blocks' => $tx->extra_blocks,
                'total_visitor_quota' => $pricing['total_visitors'],
                'used_visitors' => 0,
                'amount_paid' => $tx->total_amount,
                'gst_amount' => $tx->gst_amount,
                'discount_amount' => $tx->discount_amount,
                'coupon_code' => $tx->coupon_code,
                'payment_gateway_id' => $paymentId,
                'status' => 'active',
                'is_trial' => false,
                'starts_at' => now(),
                'expires_at' => now()->addDays($tx->plan->validity_days ?: 30),
            ]);

            $tx->update([
                'subscription_id' => $subscription->id,
                'razorpay_payment_id' => $paymentId,
                'status' => 'captured',
                'webhook_payload' => $payload,
                'paid_at' => now(),
            ]);

            AuditLogger::log('payment.webhook.captured', $tx, ['order_id' => $orderId, 'payment_id' => $paymentId], $tx->organization_id, null);
        });

        return response()->json(['status' => 'ok']);
    }
}
