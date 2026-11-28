<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Mail\OrganizerApprovalRequestMail;
use App\Mail\VisitorEmailVerificationMail;
use App\Mail\VisitorRegistrationReceivedMail;
use App\Models\Event;
use App\Models\Organization;
use App\Models\Registration;
use App\Services\DynamicMailConfigService;
use App\Services\QrTicketService;
use App\Services\QuotaService;
use App\Services\RegistrationApprovalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class PublicOrganizationController extends Controller
{
    public function showOrganizer(string $slug)
    {
        $organization = Organization::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $events = Event::withoutGlobalScope('organization')
            ->where('organization_id', $organization->id)
            ->where('status', 'published')
            ->orderBy('event_start_at')
            ->get();

        return view('public.organizer', compact('organization', 'events'));
    }

    public function showEvent(string $slug, string $eventSlug)
    {
        $organization = Organization::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $event = Event::withoutGlobalScope('organization')
            ->where('organization_id', $organization->id)
            ->where('slug', $eventSlug)
            ->whereIn('status', ['published', 'postponed', 'cancelled', 'completed'])
            ->firstOrFail();

        $schema = $event->custom_form_schema ?: Event::defaultFormSchema();
        $quotaService = app(QuotaService::class);
        $hasQuota = $quotaService->canAcceptMoreVisitors($organization, 1);

        return view('public.event', compact('organization', 'event', 'schema', 'hasQuota'));
    }

    public function shortEventRedirect(string $eventSlug)
    {
        $event = Event::withoutGlobalScope('organization')
            ->with('organization')
            ->where('slug', $eventSlug)
            ->where('status', 'published')
            ->firstOrFail();

        return redirect()->route('public.event', [
            'slug' => $event->organization->slug,
            'eventSlug' => $event->slug,
        ]);
    }

    public function registerVisitor(
        Request $request,
        string $slug,
        string $eventSlug,
        QuotaService $quotaService,
        RegistrationApprovalService $approvalService,
        DynamicMailConfigService $mailConfigService
    ) {
        $organization = Organization::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $event = Event::withoutGlobalScope('organization')
            ->where('organization_id', $organization->id)
            ->where('slug', $eventSlug)
            ->firstOrFail();

        if (! $event->isRegistrationOpen()) {
            return back()->withErrors(['form' => 'Registrations are currently closed for this event.']);
        }

        if (! $quotaService->canAcceptMoreVisitors($organization, 1)) {
            return back()->withErrors(['form' => 'Registration capacity for this organizer is currently full.']);
        }

        $schema = $event->custom_form_schema ?: Event::defaultFormSchema();
        $rules = [
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'company' => ['nullable', 'string', 'max:150'],
            'designation' => ['nullable', 'string', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'ticket_category' => ['nullable', 'string', 'max:80'],
            'consent_accepted' => ['accepted'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ];

        foreach ($schema as $field) {
            $fid = $field['id'] ?? null;
            if (! $fid || in_array($fid, ['full_name', 'email', 'phone', 'company', 'designation', 'city'], true)) {
                continue;
            }
            $fieldRules = [! empty($field['required']) ? 'required' : 'nullable'];
            if (($field['type'] ?? 'text') === 'file') {
                $fieldRules[] = 'file';
                $fieldRules[] = 'max:4096';
            } else {
                $fieldRules[] = is_array($request->input("custom.{$fid}")) ? 'array' : 'string';
            }
            $rules["custom.{$fid}"] = $fieldRules;
        }

        $validated = $request->validate($rules);

        // Duplicate Email / Phone Guard
        if (! $event->allow_multiple_registrations) {
            $duplicate = Registration::withoutGlobalScope('organization')
                ->where('event_id', $event->id)
                ->where(function ($q) use ($validated) {
                    $q->where('email', strtolower($validated['email']))
                        ->orWhere('phone', trim($validated['phone']));
                })
                ->whereIn('status', ['pending', 'approved'])
                ->exists();

            if ($duplicate) {
                return back()->withInput()->withErrors([
                    'email' => 'A registration with this email or mobile number already exists for this event.',
                ]);
            }
        }

        $customResponses = [];
        foreach ($schema as $field) {
            $fid = $field['id'] ?? null;
            if (! $fid || in_array($fid, ['full_name', 'email', 'phone', 'company', 'designation', 'city'], true)) {
                continue;
            }
            if (($field['type'] ?? 'text') === 'file' && $request->hasFile("custom.{$fid}")) {
                $path = $request->file("custom.{$fid}")->store("uploads/org_{$organization->id}/events/{$event->id}", 'public');
                $customResponses[$field['label'] ?? $fid] = $path;
            } elseif ($request->has("custom.{$fid}")) {
                $val = $request->input("custom.{$fid}");
                $customResponses[$field['label'] ?? $fid] = is_array($val) ? implode(', ', $val) : $val;
            }
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store("photos/org_{$organization->id}/events/{$event->id}", 'public');
        }

        $registration = Registration::withoutGlobalScope('organization')->create([
            'organization_id' => $organization->id,
            'event_id' => $event->id,
            'reference_code' => $approvalService->generateUniqueReferenceCode($event),
            'full_name' => $validated['full_name'],
            'email' => strtolower($validated['email']),
            'phone' => trim($validated['phone']),
            'company' => $validated['company'] ?? null,
            'designation' => $validated['designation'] ?? null,
            'city' => $validated['city'] ?? null,
            'ticket_category' => $validated['ticket_category'] ?? 'General',
            'form_responses' => $customResponses,
            'photo_path' => $photoPath,
            'status' => 'pending',
            'approval_token' => Str::random(64),
            'approval_token_expires_at' => now()->addDays(14),
            'verification_token' => Str::random(48),
            'consent_accepted' => true,
        ]);

        // Organization Branding & Public Page Approval Mode controls auto vs manual approval
        $effectiveApprovalMode = $organization->default_approval_mode ?: $event->approval_mode ?: 'auto';

        try {
            $mailConfigService->apply();

            if ($effectiveApprovalMode === 'auto' && ! $event->require_visitor_email_verification) {
                // Auto Approve: skip "pending/awaiting approval" & organizer approval emails, send QR Pass immediately
                $approvalService->approve($registration, syncDelivery: true);
            } elseif ($event->require_visitor_email_verification) {
                Mail::mailer(config('mail.default', 'smtp'))->to($registration->email)->send(new VisitorEmailVerificationMail($registration));
            } else {
                Mail::mailer(config('mail.default', 'smtp'))->to($registration->email)->send(new VisitorRegistrationReceivedMail($registration));

                $organizerEmail = $event->contact_email ?: $organization->contact_email ?: $organization->owner?->email;
                if ($organizerEmail) {
                    Mail::mailer(config('mail.default', 'smtp'))->to($organizerEmail)->send(new OrganizerApprovalRequestMail($registration));
                }
            }
        } catch (Throwable $e) {
            Log::error('Public registration email/approval error: '.$e->getMessage(), [
                'registration_id' => $registration->id,
                'mode' => $effectiveApprovalMode,
            ]);
        }

        return view('public.registration-success', [
            'organization' => $organization,
            'event' => $event,
            'registration' => $registration->fresh(),
        ]);
    }

    public function verifyVisitorEmail(
        Request $request,
        string $token,
        RegistrationApprovalService $approvalService,
        DynamicMailConfigService $mailConfigService
    ) {
        if (! $request->hasValidSignature()) {
            abort(403, 'Verification link is invalid or expired.');
        }

        $registration = Registration::withoutGlobalScope('organization')
            ->with(['event', 'organization.owner'])
            ->where('verification_token', $token)
            ->firstOrFail();

        if ($registration->email_verified_at === null) {
            $registration->forceFill([
                'email_verified_at' => now(),
                'verification_token' => null,
            ])->save();

            $mailConfigService->apply();
            $effectiveApprovalMode = $registration->organization->default_approval_mode ?: $registration->event->approval_mode ?: 'auto';
            if ($effectiveApprovalMode === 'auto') {
                $approvalService->approve($registration, syncDelivery: true);
            } else {
                $organizerEmail = $registration->event->contact_email
                    ?: $registration->organization->contact_email
                    ?: $registration->organization->owner?->email;

                if ($organizerEmail) {
                    try {
                        Mail::mailer(config('mail.default', 'smtp'))->to($organizerEmail)->send(new OrganizerApprovalRequestMail($registration));
                    } catch (Throwable) {
                    }
                }
            }
        }

        return view('public.email-verified', compact('registration'));
    }

    public function viewTicket(Request $request, int $registration, QrTicketService $qrTicketService)
    {
        if (! $request->hasValidSignature()) {
            abort(403, 'Ticket link is invalid or expired.');
        }

        $registration = Registration::withoutGlobalScope('organization')
            ->with(['event', 'organization'])
            ->findOrFail($registration);

        if ($registration->status !== 'approved') {
            abort(403, 'This registration has not been approved.');
        }

        $qrDataUri = $qrTicketService->getQrDataUri($registration);

        return view('public.ticket', compact('registration', 'qrDataUri'));
    }

    public function downloadTicketPdf(Request $request, int $registration, QrTicketService $qrTicketService)
    {
        if (! $request->hasValidSignature()) {
            abort(403, 'Download link is invalid or expired.');
        }

        $registration = Registration::withoutGlobalScope('organization')
            ->with(['event', 'organization'])
            ->findOrFail($registration);

        if ($registration->status !== 'approved') {
            abort(403, 'Only approved passes can be downloaded.');
        }

        return $qrTicketService->buildPdfTicket($registration)
            ->download('EventPass-'.$registration->reference_code.'.pdf');
    }

    public function checkInLanding(string $token, QrTicketService $qrTicketService)
    {
        $verified = $qrTicketService->verifySignedToken($token);
        $registration = null;
        if ($verified) {
            $registration = Registration::withoutGlobalScope('organization')
                ->with(['event', 'organization'])
                ->where('id', $verified['registration_id'])
                ->where('qr_token_hash', $verified['qr_token_hash'])
                ->first();
        }

        return view('public.checkin-landing', compact('registration', 'verified'));
    }
}
