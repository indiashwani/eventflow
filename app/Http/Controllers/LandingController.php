<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Event;
use App\Models\Plan;
use App\Models\Setting;
use App\Services\PricingCalculatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();
        $trialDays = (int) Setting::getValue('trial_retention_days', 5);
        $trialVisitors = (int) Setting::getValue('trial_max_visitors', 10);
        $categories = Event::categories();

        $liveEvents = Event::withoutGlobalScope('organization')
            ->with('organization')
            ->where('status', 'published')
            ->latest('id')
            ->limit(6)
            ->get();

        return view('landing', compact('plans', 'trialDays', 'trialVisitors', 'categories', 'liveEvents'));
    }

    public function calculatePrice(Request $request, PricingCalculatorService $calculator): JsonResponse
    {
        $validated = $request->validate([
            'plan_id' => ['required', 'integer', 'exists:plans,id'],
            'extra_blocks' => ['nullable', 'integer', 'min:0', 'max:100'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);
        $coupon = null;
        if (! empty($validated['coupon_code'])) {
            $coupon = Coupon::where('code', strtoupper(trim($validated['coupon_code'])))->first();
        }

        return response()->json(
            $calculator->calculate($plan, (int) ($validated['extra_blocks'] ?? 0), $coupon)
        );
    }
}
