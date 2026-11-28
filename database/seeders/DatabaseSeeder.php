<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventTeamMember;
use App\Models\Organization;
use App\Models\Plan;
use App\Models\Setting;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Default Super Admin
        User::updateOrCreate(
            ['email' => 'admin@eventflow.test'],
            [
                'name' => 'Platform Super Admin',
                'phone' => '+91 90000 00001',
                'role' => 'super_admin',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => 'Admin@12345',
            ]
        );

        // 2. Default Settings
        Setting::setValue('site_name', 'EventFlow SaaS', 'general', false);
        Setting::setValue('gst_percentage', '18', 'general', false);
        Setting::setValue('trial_max_visitors', '10', 'trial', false);
        Setting::setValue('trial_retention_days', '5', 'trial', false);

        // 3. Subscription Plans (Trial + 100 / 500 / 1,000 with '+' scaling)
        Plan::updateOrCreate(
            ['slug' => 'free-trial'],
            [
                'name' => 'Free Trial',
                'description' => 'Test full QR ticketing & gate check-in for 5 days with up to 10 visitors.',
                'base_visitor_limit' => 10,
                'base_price' => 0,
                'increment_step' => 0,
                'addon_block_price' => 0,
                'max_extra_blocks' => 0,
                'max_team_members' => 2,
                'max_events' => 1,
                'validity_days' => 5,
                'is_trial' => true,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 1,
                'features' => [
                    'Max 10 Approved Visitors',
                    '5-Day Trial Retention',
                    'Dynamic Registration Form',
                    'Signed QR Pass + PDF Ticket',
                    'Mobile Camera Gate Scanner',
                ],
            ]
        );

        Plan::updateOrCreate(
            ['slug' => 'starter-100'],
            [
                'name' => 'Starter 100',
                'description' => 'Ideal for meetups, workshops & private events. Scale in +100 visitor blocks.',
                'base_visitor_limit' => 100,
                'base_price' => 499,
                'increment_step' => 100,
                'addon_block_price' => 350,
                'max_extra_blocks' => 20,
                'max_team_members' => 2,
                'max_events' => null,
                'validity_days' => 30,
                'is_trial' => false,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 2,
                'features' => [
                    '100 Base Visitors (+100 Stepper)',
                    'Discounted ₹350 per +100 Extra Block',
                    'Unlimited Events (30-Day Validity)',
                    '2 Gate Scanner Team Members',
                    'Automated 10d / 5d / 1d Reminders',
                ],
            ]
        );

        Plan::updateOrCreate(
            ['slug' => 'growth-500'],
            [
                'name' => 'Growth 500',
                'description' => 'Built for corporate summits & conferences. Scale effortlessly in +500 visitor blocks.',
                'base_visitor_limit' => 500,
                'base_price' => 799,
                'increment_step' => 500,
                'addon_block_price' => 550,
                'max_extra_blocks' => 20,
                'max_team_members' => 3,
                'max_events' => null,
                'validity_days' => 30,
                'is_trial' => false,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 3,
                'features' => [
                    '500 Base Visitors (+500 Stepper)',
                    'Discounted ₹550 per +500 Extra Block',
                    '3 Gate Scanner Team Members',
                    'Live Present vs. No-Show CSV Export',
                    'Multi-Gate Check-in Support',
                ],
            ]
        );

        $proPlan = Plan::updateOrCreate(
            ['slug' => 'pro-scale-1000'],
            [
                'name' => 'Pro Scale 1,000',
                'description' => 'Flagship conference & exhibition plan. ₹999 base + discounted ₹700 per +1,000 extra block.',
                'base_visitor_limit' => 1000,
                'base_price' => 999,
                'increment_step' => 1000,
                'addon_block_price' => 700,
                'max_extra_blocks' => 25,
                'max_team_members' => 5,
                'max_events' => null,
                'validity_days' => 30,
                'is_trial' => false,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
                'features' => [
                    '1,000 Base Visitors (+1,000 Stepper)',
                    'Only ₹700 per +1,000 Extra Block (₹299 Saved)',
                    'Up to 5 Gate Scanner Staff per Event',
                    'Branded PDF Passes & Priority Queue',
                    'Full Attendance & No-Show Analytics',
                ],
            ]
        );

        // 4. Demo Organizer Account + Branded Page (/org/royal-events)
        $demoUser = User::updateOrCreate(
            ['email' => 'organizer@eventflow.test'],
            [
                'name' => 'Aarav Mehta',
                'phone' => '+91 98765 43210',
                'role' => 'organizer',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => 'Organizer@123',
            ]
        );

        $demoOrg = Organization::updateOrCreate(
            ['slug' => 'royal-events'],
            [
                'owner_id' => $demoUser->id,
                'name' => 'Royal Events & Summits',
                'bio' => 'Premier corporate conferences, tech summits, and executive networking experiences across India.',
                'contact_email' => 'organizer@eventflow.test',
                'contact_phone' => '+91 98765 43210',
                'brand_color' => '#4f46e5',
                'default_approval_mode' => 'auto',
                'is_active' => true,
            ]
        );

        if (! Subscription::withoutGlobalScope('organization')->where('organization_id', $demoOrg->id)->exists()) {
            Subscription::withoutGlobalScope('organization')->create([
                'organization_id' => $demoOrg->id,
                'plan_id' => $proPlan->id,
                'extra_blocks' => 1,
                'total_visitor_quota' => 2000,
                'used_visitors' => 0,
                'amount_paid' => 1699,
                'status' => 'active',
                'is_trial' => false,
                'starts_at' => now(),
                'expires_at' => now()->addDays(30),
            ]);
        }

        if (! Event::withoutGlobalScope('organization')->where('organization_id', $demoOrg->id)->exists()) {
            Event::withoutGlobalScope('organization')->create([
                'organization_id' => $demoOrg->id,
                'title' => 'India SaaS & AI Summit 2027',
                'slug' => 'india-saas-ai-summit-2027',
                'category' => 'Business Conference',
                'description' => 'Join 2,000+ founders, product architects, and engineering leaders for keynotes, live demos, and executive networking.',
                'contact_email' => 'organizer@eventflow.test',
                'contact_phone' => '+91 98765 43210',
                'venue_name' => 'JW Marriott Convention Center',
                'venue_address' => 'Senapati Bapat Road',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'country' => 'India',
                'venue_map_url' => 'https://maps.google.com/?q=Pune+Convention+Center',
                'event_start_at' => now()->addDays(15)->setTime(10, 0),
                'event_end_at' => now()->addDays(15)->setTime(18, 0),
                'checkin_opens_time' => '08:30 AM',
                'checkin_closes_time' => '05:00 PM',
                'approval_mode' => 'auto',
                'reminder_preference' => 'both',
                'reminder_eve_times' => ['09:00', '14:00', '19:00'],
                'custom_form_schema' => [
                    ...Event::defaultFormSchema(),
                    ['id' => 'industry', 'label' => 'Industry', 'type' => 'select', 'required' => true, 'options' => ['SaaS / Technology', 'FinTech', 'Healthcare', 'Education', 'Manufacturing']],
                    ['id' => 'expectation', 'label' => 'What are you expecting from this summit?', 'type' => 'textarea', 'required' => false, 'placeholder' => 'Networking, AI workshops, investor connect...'],
                ],
                'ticket_categories' => ['General', 'VIP', 'Speaker', 'Sponsor'],
                'gates' => ['Main Gate', 'VIP Gate', 'Speaker Lounge'],
                'status' => 'published',
            ]);
        }

        // 5. Demo Gate Staff Account (Scanner Only)
        $demoEvent = Event::withoutGlobalScope('organization')
            ->where('organization_id', $demoOrg->id)
            ->first();

        $staffUser = User::updateOrCreate(
            ['email' => 'staff@eventflow.test'],
            [
                'name' => 'Rohan Gate Staff',
                'phone' => '+91 98765 11111',
                'role' => 'staff',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => 'Staff@12345',
            ]
        );

        if ($demoEvent) {
            EventTeamMember::withoutGlobalScope('organization')->updateOrCreate(
                [
                    'event_id' => $demoEvent->id,
                    'user_id' => $staffUser->id,
                ],
                [
                    'organization_id' => $demoOrg->id,
                    'role' => 'checkin_staff',
                    'assigned_gate' => 'Main Gate',
                    'access_pin' => '482910',
                    'is_active' => true,
                    'assigned_by' => $demoUser->id,
                ]
            );
        }
    }
}
