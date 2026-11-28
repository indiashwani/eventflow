<?php

namespace App\Http\Middleware;

use App\Services\QuotaService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ActiveSubscriptionMiddleware
{
    public function __construct(private readonly QuotaService $quotaService) {}

    public function handle(Request $request, Closure $next): Response
    {
        $organization = $request->attributes->get('current_organization') ?? $request->user()?->organization;

        if (! $organization) {
            return redirect()->route('organizer.billing')->with('error', 'Organization profile not found.');
        }

        $subscription = $this->quotaService->getActiveSubscription($organization);
        if (! $subscription) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Your subscription or free trial has expired. Please upgrade your plan.'], 402);
            }

            return redirect()->route('organizer.billing')->with('error', 'Your subscription or free trial has expired. Please select a plan to continue.');
        }

        return $next($request);
    }
}
