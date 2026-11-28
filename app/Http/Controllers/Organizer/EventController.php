<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\EmailLog;
use App\Models\Event;
use App\Services\AuditLogger;
use App\Services\QuotaService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class EventController extends Controller
{
    public function index(Request $request, QuotaService $quotaService)
    {
        $organization = $request->user()->organization;
        $events = Event::withCount([
            'registrations as total_count',
            'registrations as pending_count' => fn ($q) => $q->where('status', 'pending'),
            'registrations as approved_count' => fn ($q) => $q->where('status', 'approved'),
            'registrations as checked_in_count' => fn ($q) => $q->where('status', 'approved')->whereNotNull('checked_in_at'),
        ])->latest('id')->get();

        $canCreate = $quotaService->canCreateEvent($organization);

        return view('organizer.events.index', compact('events', 'organization', 'canCreate'));
    }

    public function create(Request $request, QuotaService $quotaService)
    {
        $organization = $request->user()->organization;
        if (! $quotaService->canCreateEvent($organization)) {
            return redirect()->route('organizer.billing')
                ->with('error', 'Your current plan event limit or subscription has been reached.');
        }

        $categories = Event::categories();
        $defaultSchema = Event::defaultFormSchema();
        $defaultApprovalMode = $organization->default_approval_mode ?: 'auto';

        return view('organizer.events.create', compact('organization', 'categories', 'defaultSchema', 'defaultApprovalMode'));
    }

    public function store(Request $request, QuotaService $quotaService)
    {
        $organization = $request->user()->organization;
        if (! $quotaService->canCreateEvent($organization)) {
            return redirect()->route('organizer.billing')->with('error', 'Subscription required or event limit reached.');
        }

        $validated = $this->validateEventPayload($request);
        $slug = $this->uniqueEventSlug($organization->id, $validated['slug'] ?: $validated['title']);

        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $bannerPath = $request->file('banner')->store("banners/org_{$organization->id}", 'public');
        }

        $event = Event::create([
            'organization_id' => $organization->id,
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'banner_path' => $bannerPath,
            'contact_email' => $validated['contact_email'] ?? $organization->contact_email,
            'contact_phone' => $validated['contact_phone'] ?? $organization->contact_phone,
            'website_url' => $validated['website_url'] ?? null,
            'venue_name' => $validated['venue_name'],
            'venue_address' => $validated['venue_address'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'country' => $validated['country'] ?? 'India',
            'venue_map_url' => $validated['venue_map_url'] ?? null,
            'event_start_at' => $validated['event_start_at'],
            'event_end_at' => $validated['event_end_at'] ?? null,
            'checkin_opens_time' => $validated['checkin_opens_time'] ?? '08:30 AM',
            'checkin_closes_time' => $validated['checkin_closes_time'] ?? '06:00 PM',
            'registration_opens_at' => $validated['registration_opens_at'] ?? null,
            'registration_closes_at' => $validated['registration_closes_at'] ?? null,
            'max_registrations' => $validated['max_registrations'] ?? null,
            'approval_mode' => $validated['approval_mode'],
            'require_visitor_email_verification' => $request->boolean('require_visitor_email_verification'),
            'allow_multiple_registrations' => $request->boolean('allow_multiple_registrations'),
            'enable_checkout_tracking' => $request->boolean('enable_checkout_tracking'),
            'confirmation_message' => $validated['confirmation_message'] ?? 'Your registration has been received. After verification/approval, your official QR pass will be emailed to you.',
            'terms_conditions' => $validated['terms_conditions'] ?? null,
            'privacy_consent_text' => $validated['privacy_consent_text'] ?? 'I consent to share my details with the event organizer for registration and gate check-in.',
            'reminder_preference' => $validated['reminder_preference'],
            'reminder_eve_times' => [
                $validated['eve_morning'] ?? '09:00',
                $validated['eve_afternoon'] ?? '14:00',
                $validated['eve_evening'] ?? '19:00',
            ],
            'custom_form_schema' => $this->parseJsonSchema($request->input('custom_form_schema_json')),
            'ticket_categories' => $this->parseCsvList($request->input('ticket_categories_csv'), ['General', 'VIP', 'Speaker', 'Staff']),
            'gates' => $this->parseCsvList($request->input('gates_csv'), ['Main Gate', 'VIP Gate']),
            'status' => $request->input('publish_action') === 'draft' ? 'draft' : 'published',
        ]);

        AuditLogger::log('event.created', $event, ['title' => $event->title], $organization->id);

        return redirect()->route('organizer.events.show', $event)
            ->with('success', 'Event created and registration link generated!');
    }

    public function show(Request $request, Event $event)
    {
        $organization = $request->user()->organization;
        $event->loadCount([
            'registrations as total_count',
            'registrations as pending_count' => fn ($q) => $q->where('status', 'pending'),
            'registrations as approved_count' => fn ($q) => $q->where('status', 'approved'),
            'registrations as declined_count' => fn ($q) => $q->where('status', 'declined'),
            'registrations as checked_in_count' => fn ($q) => $q->where('status', 'approved')->whereNotNull('checked_in_at'),
        ]);

        $posterQrSvg = (string) QrCode::format('svg')->size(220)->margin(1)->generate($event->publicUrl());
        $emailLogs = EmailLog::where('event_id', $event->id)->latest('id')->limit(25)->get();

        return view('organizer.events.show', compact('event', 'organization', 'posterQrSvg', 'emailLogs'));
    }

    public function edit(Request $request, Event $event)
    {
        $organization = $request->user()->organization;
        $categories = Event::categories();
        $schema = $event->custom_form_schema ?: Event::defaultFormSchema();

        return view('organizer.events.edit', compact('event', 'organization', 'categories', 'schema'));
    }

    public function update(Request $request, Event $event)
    {
        $organization = $request->user()->organization;
        $validated = $this->validateEventPayload($request, $event->id);

        if ($request->hasFile('banner')) {
            $validated['banner_path'] = $request->file('banner')->store("banners/org_{$organization->id}", 'public');
        }

        $event->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'banner_path' => $validated['banner_path'] ?? $event->banner_path,
            'contact_email' => $validated['contact_email'] ?? $event->contact_email,
            'contact_phone' => $validated['contact_phone'] ?? $event->contact_phone,
            'website_url' => $validated['website_url'] ?? null,
            'venue_name' => $validated['venue_name'],
            'venue_address' => $validated['venue_address'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'country' => $validated['country'] ?? 'India',
            'venue_map_url' => $validated['venue_map_url'] ?? null,
            'event_start_at' => $validated['event_start_at'],
            'event_end_at' => $validated['event_end_at'] ?? null,
            'checkin_opens_time' => $validated['checkin_opens_time'] ?? $event->checkin_opens_time,
            'checkin_closes_time' => $validated['checkin_closes_time'] ?? $event->checkin_closes_time,
            'registration_opens_at' => $validated['registration_opens_at'] ?? null,
            'registration_closes_at' => $validated['registration_closes_at'] ?? null,
            'max_registrations' => $validated['max_registrations'] ?? null,
            'approval_mode' => $validated['approval_mode'],
            'require_visitor_email_verification' => $request->boolean('require_visitor_email_verification'),
            'allow_multiple_registrations' => $request->boolean('allow_multiple_registrations'),
            'enable_checkout_tracking' => $request->boolean('enable_checkout_tracking'),
            'confirmation_message' => $validated['confirmation_message'] ?? $event->confirmation_message,
            'terms_conditions' => $validated['terms_conditions'] ?? null,
            'privacy_consent_text' => $validated['privacy_consent_text'] ?? $event->privacy_consent_text,
            'reminder_preference' => $validated['reminder_preference'],
            'reminder_eve_times' => [
                $validated['eve_morning'] ?? '09:00',
                $validated['eve_afternoon'] ?? '14:00',
                $validated['eve_evening'] ?? '19:00',
            ],
            'custom_form_schema' => $this->parseJsonSchema($request->input('custom_form_schema_json')) ?: $event->custom_form_schema,
            'ticket_categories' => $this->parseCsvList($request->input('ticket_categories_csv'), $event->ticket_categories ?: ['General', 'VIP']),
            'gates' => $this->parseCsvList($request->input('gates_csv'), $event->gates ?: ['Main Gate']),
            'status' => $request->input('status', $event->status),
        ]);

        AuditLogger::log('event.updated', $event, ['title' => $event->title], $organization->id);

        return redirect()->route('organizer.events.show', $event)->with('success', 'Event settings & form builder updated.');
    }

    public function duplicate(Request $request, Event $event)
    {
        $organization = $request->user()->organization;
        $copy = $event->replicate();
        $copy->title = $event->title.' (Copy)';
        $copy->slug = $this->uniqueEventSlug($organization->id, $copy->title);
        $copy->status = 'draft';
        $copy->save();

        return redirect()->route('organizer.events.edit', $copy)->with('success', 'Event duplicated as draft.');
    }

    public function updateStatus(Request $request, Event $event)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:draft,published,postponed,cancelled,completed'],
        ]);

        $event->update(['status' => $validated['status']]);
        AuditLogger::log('event.status_changed', $event, ['status' => $validated['status']]);

        return back()->with('success', 'Event status updated to '.ucfirst($validated['status']).'.');
    }

    private function validateEventPayload(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:120', 'alpha_dash'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'banner' => ['nullable', 'image', 'max:4096'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'venue_name' => ['required', 'string', 'max:180'],
            'venue_address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'venue_map_url' => ['nullable', 'url', 'max:500'],
            'event_start_at' => ['required', 'date'],
            'event_end_at' => ['nullable', 'date', 'after_or_equal:event_start_at'],
            'checkin_opens_time' => ['nullable', 'string', 'max:20'],
            'checkin_closes_time' => ['nullable', 'string', 'max:20'],
            'registration_opens_at' => ['nullable', 'date'],
            'registration_closes_at' => ['nullable', 'date'],
            'max_registrations' => ['nullable', 'integer', 'min:1'],
            'approval_mode' => ['required', 'in:manual,auto'],
            'confirmation_message' => ['nullable', 'string', 'max:1000'],
            'terms_conditions' => ['nullable', 'string', 'max:4000'],
            'privacy_consent_text' => ['nullable', 'string', 'max:1000'],
            'reminder_preference' => ['required', 'in:both,10_days,5_days,1_day_only,none'],
            'eve_morning' => ['nullable', 'string', 'max:10'],
            'eve_afternoon' => ['nullable', 'string', 'max:10'],
            'eve_evening' => ['nullable', 'string', 'max:10'],
        ]);
    }

    private function uniqueEventSlug(int $orgId, string $source): string
    {
        $base = Str::slug($source) ?: 'event-'.Str::lower(Str::random(6));
        $slug = $base;
        $i = 1;
        while (Event::withoutGlobalScope('organization')->where('organization_id', $orgId)->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    private function parseJsonSchema(?string $json): array
    {
        if (! $json) {
            return Event::defaultFormSchema();
        }
        $decoded = json_decode($json, true);

        return is_array($decoded) && count($decoded) > 0 ? $decoded : Event::defaultFormSchema();
    }

    private function parseCsvList(?string $csv, array $fallback): array
    {
        if (! $csv) {
            return $fallback;
        }
        $items = array_values(array_filter(array_map('trim', explode(',', $csv))));

        return count($items) > 0 ? $items : $fallback;
    }
}
