<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Plan;
use App\Models\Setting;

class PricingCalculatorService
{
    public function calculate(Plan $plan, int $extraBlocks = 0, ?Coupon $coupon = null): array
    {
        $blocks = $plan->is_trial ? 0 : max(0, min($extraBlocks, $plan->max_extra_blocks));
        $baseVisitors = (int) $plan->base_visitor_limit;
        $incrementStep = (int) $plan->increment_step;
        $extraVisitors = $blocks * $incrementStep;
        $totalVisitors = $baseVisitors + $extraVisitors;

        $basePrice = (float) $plan->base_price;
        $addonUnitPrice = (float) $plan->addon_block_price;
        $addonTotalPrice = round($blocks * $addonUnitPrice, 2);
        $subtotal = round($basePrice + $addonTotalPrice, 2);

        $discountAmount = 0.0;
        if ($coupon && ! $plan->is_trial) {
            $discountAmount = $coupon->calculateDiscount($subtotal);
        }

        $taxableAmount = max(0, round($subtotal - $discountAmount, 2));
        $gstPercent = $plan->is_trial ? 0.0 : (float) Setting::getValue('gst_percentage', 0);
        $gstAmount = round($taxableAmount * ($gstPercent / 100), 2);
        $finalTotal = round($taxableAmount + $gstAmount, 2);

        return [
            'plan_id' => $plan->id,
            'plan_name' => $plan->name,
            'is_trial' => (bool) $plan->is_trial,
            'extra_blocks' => $blocks,
            'max_extra_blocks' => (int) $plan->max_extra_blocks,
            'base_visitor_limit' => $baseVisitors,
            'increment_step' => $incrementStep,
            'extra_visitors' => $extraVisitors,
            'total_visitors' => $totalVisitors,
            'base_price' => $basePrice,
            'addon_block_price' => $addonUnitPrice,
            'addon_total_price' => $addonTotalPrice,
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'gst_percent' => $gstPercent,
            'gst_amount' => $gstAmount,
            'final_total' => $finalTotal,
            'validity_days' => (int) $plan->validity_days,
        ];
    }
}
