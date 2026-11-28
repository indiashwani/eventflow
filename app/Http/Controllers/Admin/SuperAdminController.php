<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ContactInquiry;
use App\Models\Coupon;
use App\Models\EmailLog;
use App\Models\Event;
use App\Models\Organization;
use App\Models\PaymentTransaction;
use App\Models\Plan;
use App\Models\Registration;
use App\Models\Setting;
use App\Models\Subscription;
use App\Models\SupportTicket;
use App\Services\AuditLogger;
use App\Services\DynamicMailConfigService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'organizers' => Organization::count(),
            'active_organizers' => Organization::where('is_active', true)->count(),
            'events' => Event::withoutGlobalScope('organization')->count(),
            'registrations' => Registration::withoutGlobalScope('organization')->count(),
            'approved' => Registration::withoutGlobalScope('organization')->where('status', 'approved')->count(),
            'checked_in' => Registration::withoutGlobalScope('organization')->whereNotNull('checked_in_at')->count(),
            'total_revenue' => PaymentTransaction::withoutGlobalScope('organization')->where('status', 'captured')->sum('total_amount'),
            'monthly_revenue' => PaymentTransaction::withoutGlobalScope('organization')->where('status', 'captured')->whereMonth('paid_at', now()->month)->sum('total_amount'),
            'active_subscriptions' => Subscription::withoutGlobalScope('organization')->where('status', 'active')->where('is_trial', false)->count(),
            'active_trials' => Subscription::withoutGlobalScope('organization')->where('status', 'active')->where('is_trial', true)->count(),
            'emails_sent' => EmailLog::where('status', 'sent')->count(),
            'emails_failed' => EmailLog::where('status', 'failed')->count(),
        ];

        $recentTransactions = PaymentTransaction::withoutGlobalScope('organization')
            ->with(['organization', 'plan'])
            ->latest('id')
            ->limit(10)
            ->get();

        $recentAudits = AuditLog::with('user')->latest('id')->limit(12)->get();

        return view('admin.dashboard', compact('stats', 'recentTransactions', 'recentAudits'));
    }

    public function plans()
    {
        $plans = Plan::orderBy('sort_order')->get();

        return view('admin.plans', compact('plans'));
    }

    public function storePlan(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'base_visitor_limit' => ['required', 'integer', 'min:1'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'increment_step' => ['required', 'integer', 'min:0'],
            'addon_block_price' => ['required', 'numeric', 'min:0'],
            'max_extra_blocks' => ['required', 'integer', 'min:0', 'max:100'],
            'max_team_members' => ['required', 'integer', 'min:1', 'max:50'],
            'validity_days' => ['required', 'integer', 'min:1', 'max:365'],
            'is_trial' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $plan = Plan::create([
            ...$validated,
            'slug' => Str::slug($validated['name']).'-'.Str::lower(Str::random(4)),
            'is_trial' => $request->boolean('is_trial'),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => true,
            'sort_order' => (Plan::max('sort_order') ?? 0) + 1,
        ]);

        AuditLogger::log('admin.plan.created', $plan, ['name' => $plan->name]);

        return back()->with('success', "Plan '{$plan->name}' created.");
    }

    public function updatePlan(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'base_visitor_limit' => ['required', 'integer', 'min:1'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'increment_step' => ['required', 'integer', 'min:0'],
            'addon_block_price' => ['required', 'numeric', 'min:0'],
            'max_extra_blocks' => ['required', 'integer', 'min:0', 'max:100'],
            'max_team_members' => ['required', 'integer', 'min:1', 'max:50'],
            'validity_days' => ['required', 'integer', 'min:1', 'max:365'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $plan->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        AuditLogger::log('admin.plan.updated', $plan, ['base_price' => $plan->base_price, 'addon_block_price' => $plan->addon_block_price]);

        return back()->with('success', "Plan '{$plan->name}' pricing & limits updated.");
    }

    public function tenants()
    {
        $organizations = Organization::with(['owner', 'activeSubscription.plan'])
            ->withCount(['events', 'registrations'])
            ->latest('id')
            ->paginate(20);

        return view('admin.tenants', compact('organizations'));
    }

    public function toggleTenant(Organization $organization)
    {
        $newState = ! $organization->is_active;
        $organization->update(['is_active' => $newState]);
        $organization->owner?->update(['is_active' => $newState]);

        AuditLogger::log('admin.tenant.toggled', $organization, ['is_active' => $newState], $organization->id);

        return back()->with('success', "Organization '{$organization->name}' status updated.");
    }

    public function settings()
    {
        $payment = Setting::getGroup('payment');
        $mail = Setting::getGroup('mail');
        $trial = Setting::getGroup('trial');
        $general = Setting::getGroup('general');

        return view('admin.settings', compact('payment', 'mail', 'trial', 'general'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:120'],
            'gst_percentage' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'trial_max_visitors' => ['required', 'integer', 'min:1', 'max:100'],
            'trial_retention_days' => ['required', 'integer', 'min:1', 'max:30'],
            'razorpay_key_id' => ['nullable', 'string', 'max:255'],
            'razorpay_key_secret' => ['nullable', 'string', 'max:255'],
            'razorpay_webhook_secret' => ['nullable', 'string', 'max:255'],
            'mail_mailer' => ['nullable', 'string', 'max:40'],
            'mail_host' => ['nullable', 'string', 'max:255'],
            'mail_port' => ['nullable', 'integer'],
            'mail_username' => ['nullable', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:255'],
            'mail_encryption' => ['nullable', 'string', 'max:20'],
            'mail_from_address' => ['nullable', 'email', 'max:255'],
            'mail_from_name' => ['nullable', 'string', 'max:120'],
        ]);

        Setting::setValue('site_name', $validated['site_name'], 'general', false);
        Setting::setValue('gst_percentage', $validated['gst_percentage'] ?? 0, 'general', false);
        Setting::setValue('trial_max_visitors', $validated['trial_max_visitors'], 'trial', false);
        Setting::setValue('trial_retention_days', $validated['trial_retention_days'], 'trial', false);

        if (! empty($validated['razorpay_key_id'])) {
            Setting::setValue('razorpay_key_id', $validated['razorpay_key_id'], 'payment', true);
        }
        if (! empty($validated['razorpay_key_secret'])) {
            Setting::setValue('razorpay_key_secret', $validated['razorpay_key_secret'], 'payment', true);
        }
        if (! empty($validated['razorpay_webhook_secret'])) {
            Setting::setValue('razorpay_webhook_secret', $validated['razorpay_webhook_secret'], 'payment', true);
        }

        Setting::setValue('mail_mailer', $validated['mail_mailer'] ?? 'smtp', 'mail', false);
        Setting::setValue('mail_host', $validated['mail_host'] ?? null, 'mail', false);
        Setting::setValue('mail_port', $validated['mail_port'] ?? 587, 'mail', false);
        Setting::setValue('mail_username', $validated['mail_username'] ?? null, 'mail', false);
        if (! empty($validated['mail_password'])) {
            Setting::setValue('mail_password', $validated['mail_password'], 'mail', true);
        }
        Setting::setValue('mail_encryption', $validated['mail_encryption'] ?? 'tls', 'mail', false);
        Setting::setValue('mail_from_address', $validated['mail_from_address'] ?? null, 'mail', false);
        Setting::setValue('mail_from_name', $validated['mail_from_name'] ?? $validated['site_name'], 'mail', false);

        AuditLogger::log('admin.settings.updated', null, ['updated_groups' => ['general', 'trial', 'payment', 'mail']]);

        return back()->with('success', 'Platform, Razorpay, SMTP, and Free Trial settings saved (secrets encrypted).');
    }

    public function testEmail(Request $request, DynamicMailConfigService $mailConfigService)
    {
        $request->validate(['test_email' => ['required', 'email']]);
        try {
            $mailConfigService->apply();
            Mail::raw('This is a test email from EventFlow Super Admin SMTP configuration.', function ($msg) use ($request) {
                $msg->to($request->input('test_email'))->subject('EventFlow SMTP Test Successful');
            });

            return back()->with('success', 'Test email dispatched to '.$request->input('test_email'));
        } catch (Throwable $e) {
            return back()->with('error', 'SMTP Test Failed: '.$e->getMessage());
        }
    }

    public function operations()
    {
        $coupons = Coupon::latest('id')->get();
        $tickets = SupportTicket::withoutGlobalScope('organization')->with(['organization', 'user'])->latest('id')->get();
        $auditLogs = AuditLog::with(['user', 'organization'])->latest('id')->limit(40)->get();
        $events = Event::withoutGlobalScope('organization')->with('organization')->withCount('registrations')->latest('id')->limit(30)->get();

        return view('admin.operations', compact('coupons', 'tickets', 'auditLogs', 'events'));
    }

    public function storeCoupon(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'discount_type' => ['required', 'in:percent,fixed'],
            'discount_value' => ['required', 'numeric', 'min:1'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
        ]);

        Coupon::create([
            ...$validated,
            'code' => strtoupper(trim($validated['code'])),
            'is_active' => true,
        ]);

        return back()->with('success', 'Coupon created.');
    }

    public function replyTicket(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,in_progress,resolved,closed'],
            'admin_reply' => ['required', 'string', 'max:2000'],
        ]);

        $ticket->update($validated);

        return back()->with('success', 'Ticket updated.');
    }

    public function inquiries(Request $request)
    {
        $statusFilter = $request->query('status', 'all');
        $counts = [
            'all' => ContactInquiry::count(),
            'new' => ContactInquiry::where('status', 'new')->count(),
            'contacted' => ContactInquiry::where('status', 'contacted')->count(),
            'resolved' => ContactInquiry::where('status', 'resolved')->count(),
        ];

        $inquiries = ContactInquiry::when(
            in_array($statusFilter, ['new', 'contacted', 'resolved'], true),
            fn ($q) => $q->where('status', $statusFilter)
        )
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.inquiries', compact('inquiries', 'statusFilter', 'counts'));
    }

    public function updateInquiry(Request $request, ContactInquiry $inquiry)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,contacted,resolved'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry->update($validated);
        AuditLogger::log('admin.inquiry.updated', $inquiry, ['status' => $validated['status']]);

        return back()->with('success', 'Inquiry status & notes updated.');
    }

    public function destroyInquiry(ContactInquiry $inquiry)
    {
        AuditLogger::log('admin.inquiry.deleted', $inquiry, ['email' => $inquiry->email]);
        $inquiry->delete();

        return back()->with('success', 'Contact inquiry deleted.');
    }
}
