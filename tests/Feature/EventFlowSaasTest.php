<?php

namespace Tests\Feature;

use App\Jobs\SendEventReminderJob;
use App\Mail\ApprovedQrInvitationMail;
use App\Mail\ContactInquiryMail;
use App\Mail\OrganizerApprovalRequestMail;
use App\Mail\VisitorRegistrationReceivedMail;
use App\Models\ContactInquiry;
use App\Models\Event;
use App\Models\EventTeamMember;
use App\Models\Organization;
use App\Models\Plan;
use App\Models\Registration;
use App\Models\Setting;
use App\Models\Subscription;
use App\Models\User;
use App\Services\PricingCalculatorService;
use App\Services\QrTicketService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EventFlowSaasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_pricing_calculator_handles_plus_stepper_scaling_correctly(): void
    {
        $proPlan = Plan::where('slug', 'pro-scale-1000')->firstOrFail();
        $calculator = app(PricingCalculatorService::class);

        // 1,000 base (₹999) + 4 x +1,000 blocks (4 x ₹700) = 5,000 visitors, ₹3,799 subtotal
        Setting::setValue('gst_percentage', '0', 'general', false);
        $result = $calculator->calculate($proPlan, 4);

        $this->assertSame(5000, $result['total_visitors']);
        $this->assertSame(999.0, $result['base_price']);
        $this->assertSame(2800.0, $result['addon_total_price']);
        $this->assertSame(3799.0, $result['final_total']);
    }

    public function test_public_registration_approval_and_gate_scanner_verification_flow(): void
    {
        Mail::fake();

        $org = Organization::where('slug', 'royal-events')->firstOrFail();
        $org->update(['default_approval_mode' => 'manual']);
        $event = Event::withoutGlobalScope('organization')->where('organization_id', $org->id)->firstOrFail();
        $event->update(['approval_mode' => 'manual']);

        // 1. Visitor submits public registration form
        $response = $this->post(route('public.event.register', [$org->slug, $event->slug]), [
            'full_name' => 'Priya Sharma',
            'email' => 'priya@example.com',
            'phone' => '+919876543210',
            'company' => 'Acme Tech',
            'custom' => [
                'industry' => 'SaaS / Technology',
            ],
            'consent_accepted' => '1',
        ]);
        $response->assertStatus(200);

        $registration = Registration::withoutGlobalScope('organization')->where('email', 'priya@example.com')->firstOrFail();
        $this->assertSame('pending', $registration->status);

        // 2. Duplicate submission is blocked
        $dupResponse = $this->post(route('public.event.register', [$org->slug, $event->slug]), [
            'full_name' => 'Priya Sharma',
            'email' => 'priya@example.com',
            'phone' => '+919876543210',
            'custom' => [
                'industry' => 'SaaS / Technology',
            ],
            'consent_accepted' => '1',
        ]);
        $dupResponse->assertSessionHasErrors('email');

        // 3. Organizer approves visitor -> generates signed token & immediately sends QR email
        $organizer = $org->owner;
        $this->actingAs($organizer)
            ->post(route('organizer.leads.approve', $registration))
            ->assertRedirect();

        Mail::assertSent(ApprovedQrInvitationMail::class, 1);

        // 3b. Organizer clicks Resend QR -> immediately sends QR email again
        $this->actingAs($organizer)
            ->post(route('organizer.leads.resend', $registration))
            ->assertRedirect()
            ->assertSessionHas('success');

        Mail::assertSent(ApprovedQrInvitationMail::class, 2);

        $registration->refresh();
        $this->assertSame('approved', $registration->status);
        $this->assertNotNull($registration->signed_token);
        $this->assertNotNull($registration->qr_token_hash);

        // 4. Gate Scanner: First valid scan -> GREEN
        $scanValid = $this->actingAs($organizer)
            ->postJson(route('api.scanner.verify'), [
                'event_id' => $event->id,
                'token' => $registration->signed_token,
                'gate_name' => 'Main Gate',
            ]);
        $scanValid->assertOk()
            ->assertJson([
                'status' => 'valid',
                'banner' => 'green',
            ]);

        // 5. Gate Scanner: Second scan -> AMBER DUPLICATE
        $scanDuplicate = $this->actingAs($organizer)
            ->postJson(route('api.scanner.verify'), [
                'event_id' => $event->id,
                'token' => $registration->signed_token,
                'gate_name' => 'VIP Gate',
            ]);
        $scanDuplicate->assertOk()
            ->assertJson([
                'status' => 'duplicate',
                'banner' => 'amber',
            ]);

        // 6. Gate Scanner: Forged token -> RED INVALID
        $scanInvalid = $this->actingAs($organizer)
            ->postJson(route('api.scanner.verify'), [
                'event_id' => $event->id,
                'token' => '999.999.tampered.badsignature',
            ]);
        $scanInvalid->assertOk()
            ->assertJson([
                'status' => 'invalid',
                'banner' => 'red',
            ]);
    }

    public function test_pdf_ticket_generates_cleanly_without_imagick(): void
    {
        $org = Organization::where('slug', 'royal-events')->firstOrFail();
        $event = Event::withoutGlobalScope('organization')->where('organization_id', $org->id)->firstOrFail();

        $reg = Registration::withoutGlobalScope('organization')->create([
            'organization_id' => $org->id,
            'event_id' => $event->id,
            'reference_code' => 'EVT-2026-99999',
            'full_name' => 'Vikram Rao',
            'email' => 'vikram@example.com',
            'phone' => '+919999988888',
            'status' => 'approved',
        ]);

        $qrService = app(QrTicketService::class);
        $tokens = $qrService->generateSignedToken($reg);
        $reg->update($tokens);

        $pdfBytes = $qrService->buildPdfTicket($reg)->output();
        $this->assertStringStartsWith('%PDF', $pdfBytes);
    }

    public function test_multi_tenant_isolation_blocks_cross_organizer_access(): void
    {
        $orgA = Organization::where('slug', 'royal-events')->firstOrFail();
        $eventA = Event::withoutGlobalScope('organization')->where('organization_id', $orgA->id)->firstOrFail();

        $userB = User::create([
            'name' => 'Org B Owner',
            'email' => 'orgb@example.com',
            'role' => 'organizer',
            'is_active' => true,
            'password' => 'Password@123',
        ]);
        Organization::create([
            'owner_id' => $userB->id,
            'name' => 'Org B',
            'slug' => 'org-b',
            'is_active' => true,
        ]);

        // Organizer B cannot open Organizer A's event or scanner
        $this->actingAs($userB)
            ->get(route('organizer.events.show', $eventA))
            ->assertStatus(404);

        $this->actingAs($userB)
            ->get(route('scanner.show', $eventA->id))
            ->assertStatus(403);
    }

    public function test_trial_purge_command_deletes_expired_trial_data_and_preserves_paid_orgs(): void
    {
        $trialPlan = Plan::where('is_trial', true)->firstOrFail();
        $trialUser = User::create([
            'name' => 'Trial User',
            'email' => 'trial@example.com',
            'role' => 'organizer',
            'is_active' => true,
            'password' => 'Password@123',
        ]);
        $trialOrg = Organization::create([
            'owner_id' => $trialUser->id,
            'name' => 'Trial Org',
            'slug' => 'trial-org',
            'is_active' => true,
        ]);
        $trialSub = Subscription::withoutGlobalScope('organization')->create([
            'organization_id' => $trialOrg->id,
            'plan_id' => $trialPlan->id,
            'extra_blocks' => 0,
            'total_visitor_quota' => 10,
            'used_visitors' => 1,
            'status' => 'active',
            'is_trial' => true,
            'starts_at' => now()->subDays(6),
            'expires_at' => now()->subDay(),
            'trial_ends_at' => now()->subDay(),
        ]);
        $trialEvent = Event::withoutGlobalScope('organization')->create([
            'organization_id' => $trialOrg->id,
            'title' => 'Trial Event',
            'slug' => 'trial-event',
            'venue_name' => 'Test Hall',
            'event_start_at' => now()->addDays(2),
            'status' => 'published',
        ]);
        Registration::withoutGlobalScope('organization')->create([
            'organization_id' => $trialOrg->id,
            'event_id' => $trialEvent->id,
            'reference_code' => 'EVT-TRIAL-001',
            'full_name' => 'Trial Guest',
            'email' => 'guest@trial.com',
            'phone' => '9999900000',
            'status' => 'approved',
        ]);

        $this->artisan('trial:purge-expired')->assertExitCode(0);

        $this->assertDatabaseHas('subscriptions', ['id' => $trialSub->id, 'status' => 'purged']);
        $this->assertDatabaseMissing('events', ['id' => $trialEvent->id]);
        $this->assertDatabaseMissing('registrations', ['reference_code' => 'EVT-TRIAL-001']);

        // Paid Royal Events remains untouched
        $this->assertDatabaseHas('organizations', ['slug' => 'royal-events']);
        $this->assertDatabaseHas('events', ['slug' => 'india-saas-ai-summit-2027']);
    }

    public function test_reminder_scheduler_dispatches_10d_5d_and_idempotent_jobs(): void
    {
        Bus::fake();

        $org = Organization::where('slug', 'royal-events')->firstOrFail();
        $event5d = Event::withoutGlobalScope('organization')->create([
            'organization_id' => $org->id,
            'title' => '5 Day Reminder Event',
            'slug' => 'five-day-event',
            'venue_name' => 'Expo Center',
            'event_start_at' => now()->addDays(5),
            'reminder_preference' => 'both',
            'status' => 'published',
        ]);

        Registration::withoutGlobalScope('organization')->create([
            'organization_id' => $org->id,
            'event_id' => $event5d->id,
            'reference_code' => 'EVT-REM-001',
            'full_name' => 'Ananya Verma',
            'email' => 'ananya@example.com',
            'phone' => '9876500001',
            'status' => 'approved',
        ]);

        // First run dispatches 1 reminder
        $this->artisan('events:send-reminders')->assertExitCode(0);
        Bus::assertDispatchedTimes(SendEventReminderJob::class, 1);

        // Second run does not duplicate
        $this->artisan('events:send-reminders')->assertExitCode(0);
        Bus::assertDispatchedTimes(SendEventReminderJob::class, 1);
    }

    public function test_only_organizer_or_authorized_staff_can_delete_leads(): void
    {
        $org = Organization::where('slug', 'royal-events')->firstOrFail();
        $organizer = $org->owner;
        $event = Event::withoutGlobalScope('organization')->where('organization_id', $org->id)->firstOrFail();
        $staff = User::where('email', 'staff@eventflow.test')->firstOrFail();
        $teamMember = EventTeamMember::withoutGlobalScope('organization')
            ->where('event_id', $event->id)
            ->where('user_id', $staff->id)
            ->firstOrFail();

        $lead1 = Registration::withoutGlobalScope('organization')->create([
            'organization_id' => $org->id,
            'event_id' => $event->id,
            'reference_code' => 'EVT-DEL-001',
            'full_name' => 'Delete Test 1',
            'email' => 'del1@example.com',
            'phone' => '9876500011',
            'status' => 'pending',
        ]);

        $lead2 = Registration::withoutGlobalScope('organization')->create([
            'organization_id' => $org->id,
            'event_id' => $event->id,
            'reference_code' => 'EVT-DEL-002',
            'full_name' => 'Delete Test 2',
            'email' => 'del2@example.com',
            'phone' => '9876500012',
            'status' => 'approved',
        ]);

        // 1. Default checkin_staff (without can_delete_leads) is blocked (403)
        $this->actingAs($staff)
            ->delete(route('organizer.leads.destroy', $lead1))
            ->assertStatus(403);

        // 2. Organizer grants lead delete permission to that staff member
        $this->actingAs($organizer)
            ->post(route('organizer.team.toggle-delete', $teamMember))
            ->assertRedirect();

        $this->assertTrue($teamMember->fresh()->can_delete_leads);

        // 3. Authorized staff can now view leads and delete lead1
        $this->actingAs($staff)
            ->get(route('organizer.leads.index'))
            ->assertStatus(200);

        $this->actingAs($staff)
            ->delete(route('organizer.leads.destroy', $lead1))
            ->assertRedirect();

        $this->assertDatabaseMissing('registrations', ['id' => $lead1->id]);

        // 4. Organizer can delete lead2 directly
        $this->actingAs($organizer)
            ->delete(route('organizer.leads.destroy', $lead2))
            ->assertRedirect();

        $this->assertDatabaseMissing('registrations', ['id' => $lead2->id]);
    }

    public function test_auto_approve_mode_sends_qr_email_immediately_with_png_qr_and_org_branding(): void
    {
        Mail::fake();

        $org = Organization::where('slug', 'royal-events')->firstOrFail();
        $organizer = $org->owner;
        $event = Event::withoutGlobalScope('organization')->where('organization_id', $org->id)->firstOrFail();

        // Default is auto-approve — even if event row had 'manual' from before, org default_approval_mode='auto' takes effect
        $this->assertSame('auto', $org->default_approval_mode);
        $event->update(['approval_mode' => 'manual']);

        $response = $this->post(route('public.event.register', [$org->slug, $event->slug]), [
            'full_name' => 'Auto Approved Guest',
            'email' => 'autoguest@example.com',
            'phone' => '+919876540000',
            'custom' => ['industry' => 'FinTech'],
            'consent_accepted' => '1',
        ]);
        $response->assertStatus(200);

        $reg = Registration::withoutGlobalScope('organization')->where('email', 'autoguest@example.com')->firstOrFail();
        $this->assertSame('approved', $reg->status);
        $this->assertNotNull($reg->signed_token);

        // Must send QR invitation immediately and NEVER send pending/organizer approval emails
        Mail::assertSent(ApprovedQrInvitationMail::class, function (ApprovedQrInvitationMail $mail) use ($org) {
            $html = $mail->render();
            return str_starts_with($mail->qrPngBinary, "\x89PNG")
                && str_contains($html, e($org->name));
        });
        Mail::assertNotSent(VisitorRegistrationReceivedMail::class);
        Mail::assertNotSent(OrganizerApprovalRequestMail::class);

        // Approve All Pending clears any leftover old pending leads
        $oldPending = Registration::withoutGlobalScope('organization')->create([
            'organization_id' => $org->id,
            'event_id' => $event->id,
            'reference_code' => 'EVT-OLD-001',
            'full_name' => 'Old Pending Guest',
            'email' => 'oldpending@example.com',
            'phone' => '9876500099',
            'status' => 'pending',
        ]);

        $this->actingAs($organizer)
            ->post(route('organizer.leads.approve-all'), ['event_id' => $event->id])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('approved', $oldPending->fresh()->status);
        Mail::assertSent(ApprovedQrInvitationMail::class, 2);

        // Organizer can switch to manual approval in Organization Branding & Settings
        $this->actingAs($organizer)
            ->post(route('organizer.settings.update'), [
                'name' => $org->name,
                'slug' => $org->slug,
                'default_approval_mode' => 'manual',
            ])
            ->assertRedirect();

        $this->assertSame('manual', $org->fresh()->default_approval_mode);
        $this->assertSame('manual', $event->fresh()->approval_mode);

        // Organizer can switch back to auto-approve cleanly without 500 error
        $this->actingAs($organizer)
            ->post(route('organizer.settings.update'), [
                'name' => $org->name,
                'slug' => $org->slug,
                'default_approval_mode' => 'auto',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('auto', $org->fresh()->default_approval_mode);
    }

    public function test_contact_inquiry_saves_emails_super_admin_and_shows_in_admin_panel(): void
    {
        Mail::fake();

        $response = $this->post(route('contact.store'), [
            'name' => 'Vikramaditya Singh',
            'email' => 'vikram@corp.in',
            'phone' => '+919822001122',
            'event_type' => 'Business Conference',
            'event_date' => now()->addDays(30)->toDateString(),
            'estimated_visitors' => '2500',
            'message' => 'We need a 2,500 visitor conference pass system with 3 entry gates.',
            'source_page' => 'contact_page',
        ]);

        $response->assertRedirect()->assertSessionHas('contact_success');

        $inquiry = ContactInquiry::where('email', 'vikram@corp.in')->firstOrFail();
        $this->assertSame('new', $inquiry->status);

        Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail) {
            return $mail->hasTo('admin@eventflow.test');
        });

        $admin = User::where('role', 'super_admin')->firstOrFail();
        $this->actingAs($admin)
            ->get(route('admin.inquiries'))
            ->assertStatus(200)
            ->assertSee('Vikramaditya Singh');

        $this->actingAs($admin)
            ->post(route('admin.inquiries.update', $inquiry), [
                'status' => 'contacted',
                'admin_notes' => 'Scheduled demo call.',
            ])
            ->assertRedirect();

        $this->assertSame('contacted', $inquiry->fresh()->status);
    }

    public function test_role_url_prefixes_and_profile_management_for_admin_organizer_and_staff(): void
    {
        Mail::fake();

        $admin = User::where('role', 'super_admin')->firstOrFail();
        $org = Organization::where('slug', 'royal-events')->firstOrFail();
        $organizer = $org->owner;
        $staff = User::where('email', 'staff@eventflow.test')->firstOrFail();

        // 1. Verify /admin/* and /org/* URL prefixes work and /org/{slug} public page still resolves
        $this->assertStringEndsWith('/admin/profile', route('admin.profile'));
        $this->assertStringEndsWith('/org/dashboard', route('organizer.dashboard'));
        $this->assertStringEndsWith('/org/profile', route('organizer.profile'));
        $this->assertStringEndsWith('/staff/profile', route('staff.profile'));

        $this->actingAs($admin)->get('/admin/profile')->assertStatus(200);
        $this->actingAs($organizer)->get('/org/dashboard')->assertStatus(200);
        $this->actingAs($organizer)->get('/org/profile')->assertStatus(200);
        $this->actingAs($staff)->get('/staff/profile')->assertStatus(200);
        $this->get('/org/royal-events')->assertStatus(200);

        // 2. Super Admin updates email -> Contact form sends to the updated Super Admin email
        $this->actingAs($admin)
            ->post(route('admin.profile.update'), [
                'name' => 'Lead Admin Updated',
                'email' => 'newadmin@eventflow.test',
                'phone' => '+919900009900',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->post(route('contact.store'), [
            'name' => 'Enterprise Client',
            'email' => 'client@enterprise.com',
            'phone' => '+919800001122',
            'message' => 'Testing routed admin email.',
        ])->assertRedirect();

        Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail) {
            return $mail->hasTo('newadmin@eventflow.test');
        });

        // 3. Organizer and Staff can update their own profile & reserved slug is blocked
        $this->actingAs($organizer)
            ->post(route('organizer.profile.update'), [
                'name' => 'Aarav Updated',
                'email' => $organizer->email,
                'phone' => '+919876599999',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertSame('Aarav Updated', $organizer->fresh()->name);

        $this->actingAs($organizer)
            ->post(route('organizer.settings.update'), [
                'name' => $org->name,
                'slug' => 'dashboard',
                'default_approval_mode' => 'auto',
            ])
            ->assertSessionHasErrors('slug');

        $this->actingAs($staff)
            ->post(route('staff.profile.update'), [
                'name' => 'Rohan Scanner Updated',
                'email' => $staff->email,
                'phone' => '+919876522222',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertSame('Rohan Scanner Updated', $staff->fresh()->name);
    }
}
