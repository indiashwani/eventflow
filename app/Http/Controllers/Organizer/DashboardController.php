<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\EmailLog;
use App\Models\Event;
use App\Models\Registration;
use App\Models\SupportTicket;
use App\Services\AuditLogger;
use App\Services\QuotaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index(Request $request, QuotaService $quotaService)
    {
        $organization = $request->user()->organization;
        $subscription = $quotaService->getActiveSubscription($organization);
        $approvedUsed = $quotaService->approvedVisitorCount($organization);
        $totalQuota = $subscription?->total_visitor_quota ?? 0;

        $events = Event::withCount([
            'registrations as total_registrations_count',
            'registrations as pending_count' => fn ($q) => $q->where('status', 'pending'),
            'registrations as approved_count' => fn ($q) => $q->where('status', 'approved'),
            'registrations as checked_in_count' => fn ($q) => $q->where('status', 'approved')->whereNotNull('checked_in_at'),
        ])->latest('id')->get();

        $totals = [
            'events' => $events->count(),
            'registered' => Registration::count(),
            'pending' => Registration::where('status', 'pending')->count(),
            'approved' => $approvedUsed,
            'checked_in' => Registration::where('status', 'approved')->whereNotNull('checked_in_at')->count(),
        ];
        $totals['no_show'] = max(0, $totals['approved'] - $totals['checked_in']);

        $recentRegistrations = Registration::with('event')
            ->latest('id')
            ->limit(8)
            ->get();

        $emailStats = [
            'sent' => EmailLog::where('organization_id', $organization->id)->where('status', 'sent')->count(),
            'failed' => EmailLog::where('organization_id', $organization->id)->where('status', 'failed')->count(),
        ];

        return view('organizer.dashboard', compact(
            'organization',
            'subscription',
            'approvedUsed',
            'totalQuota',
            'events',
            'totals',
            'recentRegistrations',
            'emailStats'
        ));
    }

    public function settings(Request $request)
    {
        $organization = $request->user()->organization;

        return view('organizer.settings', compact('organization'));
    }

    public function updateSettings(Request $request)
    {
        $organization = $request->user()->organization;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:100', 'alpha_dash', 'unique:organizations,slug,'.$organization->id, Rule::notIn(\App\Models\Organization::reservedSlugs())],
            'bio' => ['nullable', 'string', 'max:1500'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'brand_color' => ['nullable', 'string', 'max:20'],
            'default_approval_mode' => ['required', 'in:auto,manual'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'banner' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('logo')) {
            File::ensureDirectoryExists(storage_path("app/public/branding/org_{$organization->id}"));
            $validated['logo_path'] = $request->file('logo')->store("branding/org_{$organization->id}", 'public');
        }
        if ($request->hasFile('banner')) {
            File::ensureDirectoryExists(storage_path("app/public/branding/org_{$organization->id}"));
            $validated['banner_path'] = $request->file('banner')->store("branding/org_{$organization->id}", 'public');
        }

        // Self-heal if host database hasn't run incremental migration yet
        if (! Schema::hasColumn('organizations', 'default_approval_mode')) {
            try {
                Schema::table('organizations', function ($table) {
                    $table->enum('default_approval_mode', ['auto', 'manual'])->default('auto')->after('brand_color');
                });
            } catch (\Throwable) {
                unset($validated['default_approval_mode']);
            }
        }

        unset($validated['logo'], $validated['banner']);
        $organization->update($validated);

        if (isset($validated['default_approval_mode'])) {
            $organization->events()->update(['approval_mode' => $validated['default_approval_mode']]);
        }

        AuditLogger::log('organization.settings.updated', $organization, [
            'default_approval_mode' => $validated['default_approval_mode'] ?? 'auto',
        ], $organization->id, $request->user()->id);

        return back()->with('success', 'Organization branding & approval mode updated.');
    }

    public function support(Request $request)
    {
        $tickets = SupportTicket::latest('id')->get();

        return view('organizer.support', compact('tickets'));
    }

    public function storeSupport(Request $request)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', 'max:60'],
            'priority' => ['required', 'in:low,medium,high'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        SupportTicket::create([
            'organization_id' => $request->user()->organization->id,
            'user_id' => $request->user()->id,
            ...$validated,
        ]);

        return back()->with('success', 'Support ticket submitted. Our team will respond shortly.');
    }
}
