<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Services\RegistrationApprovalService;
use Illuminate\Http\Request;
use RuntimeException;

class ApprovalLinkController extends Controller
{
    public function review(Request $request, string $token, string $decision)
    {
        if (! $request->hasValidSignature() || ! in_array($decision, ['approve', 'decline'], true)) {
            abort(403, 'This approval link is invalid or has expired.');
        }

        $registration = Registration::withoutGlobalScope('organization')
            ->with(['event', 'organization'])
            ->where('approval_token', $token)
            ->first();

        if (! $registration || ($registration->approval_token_expires_at && $registration->approval_token_expires_at->isPast())) {
            return view('public.approval-result', [
                'success' => false,
                'title' => 'Action Already Completed or Expired',
                'message' => 'This single-use approval link has already been processed or expired.',
                'registration' => null,
            ]);
        }

        return view('public.approval-confirm', [
            'registration' => $registration,
            'decision' => $decision,
            'token' => $token,
        ]);
    }

    public function confirm(Request $request, string $token, RegistrationApprovalService $approvalService)
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approve,decline'],
            'decline_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $registration = Registration::withoutGlobalScope('organization')
            ->with(['event', 'organization'])
            ->where('approval_token', $token)
            ->first();

        if (! $registration) {
            return view('public.approval-result', [
                'success' => false,
                'title' => 'Already Processed',
                'message' => 'This registration decision has already been recorded.',
                'registration' => null,
            ]);
        }

        try {
            if ($validated['decision'] === 'approve') {
                $registration = $approvalService->approve($registration, auth()->user());
                return view('public.approval-result', [
                    'success' => true,
                    'title' => 'Visitor Approved & QR Pass Dispatched',
                    'message' => "{$registration->full_name} ({$registration->reference_code}) has been approved. Their official Invitation Email and PDF QR Pass are being delivered now.",
                    'registration' => $registration,
                ]);
            }

            $registration = $approvalService->decline($registration, auth()->user(), $validated['decline_reason'] ?? null);

            return view('public.approval-result', [
                'success' => true,
                'title' => 'Registration Declined',
                'message' => "{$registration->full_name} has been marked as declined and notified politely.",
                'registration' => $registration,
            ]);
        } catch (RuntimeException $e) {
            return view('public.approval-result', [
                'success' => false,
                'title' => 'Action Blocked',
                'message' => $e->getMessage(),
                'registration' => $registration,
            ]);
        }
    }
}
