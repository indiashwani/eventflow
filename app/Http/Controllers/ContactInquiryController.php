<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiryMail;
use App\Models\ContactInquiry;
use App\Models\Event;
use App\Models\Setting;
use App\Models\User;
use App\Services\DynamicMailConfigService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactInquiryController extends Controller
{
    public function show()
    {
        $categories = Event::categories();
        $siteName = Setting::getValue('site_name', 'EventFlow SaaS');

        return view('contact', compact('categories', 'siteName'));
    }

    public function store(Request $request, DynamicMailConfigService $mailConfigService)
    {
        // Honeypot anti-spam guard
        if ($request->filled('website_hp')) {
            return back()->with('success', 'Thank you! Your inquiry has been received.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'event_type' => ['nullable', 'string', 'max:100'],
            'event_date' => ['nullable', 'date'],
            'estimated_visitors' => ['nullable', 'string', 'max:60'],
            'message' => ['required', 'string', 'min:5', 'max:4000'],
            'source_page' => ['nullable', 'in:homepage,contact_page'],
        ]);

        $inquiry = ContactInquiry::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'phone' => trim($validated['phone']),
            'event_type' => $validated['event_type'] ?? null,
            'event_date' => $validated['event_date'] ?? null,
            'estimated_visitors' => $validated['estimated_visitors'] ?? null,
            'message' => $validated['message'],
            'source_page' => $validated['source_page'] ?? 'contact_page',
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        // Notify all active Super Admins via email
        try {
            $mailConfigService->apply();
            $mailerName = config('mail.default', 'smtp');

            $adminEmails = User::where('role', 'super_admin')
                ->where('is_active', true)
                ->pluck('email')
                ->filter()
                ->unique()
                ->values();

            $configuredFrom = Setting::getValue('mail_from_address') ?: Setting::getValue('mail_username');
            if ($adminEmails->isEmpty() && $configuredFrom && filter_var($configuredFrom, FILTER_VALIDATE_EMAIL)) {
                $adminEmails = collect([$configuredFrom]);
            }

            foreach ($adminEmails as $adminEmail) {
                Mail::mailer($mailerName)->to($adminEmail)->send(new ContactInquiryMail($inquiry));
            }
        } catch (Throwable $e) {
            Log::error('Contact inquiry email notification failed: '.$e->getMessage(), [
                'inquiry_id' => $inquiry->id,
            ]);
        }

        return back()->with('contact_success', 'Thank you, '.$inquiry->name.'! Your inquiry has been received and sent to our team. We will contact you shortly.');
    }
}
