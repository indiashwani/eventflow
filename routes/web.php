<?php

use App\Http\Controllers\Admin\SuperAdminController;
use App\Http\Controllers\ApprovalLinkController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ContactInquiryController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Organizer\BillingController;
use App\Http\Controllers\Organizer\DashboardController;
use App\Http\Controllers\Organizer\EventController;
use App\Http\Controllers\Organizer\LeadController;
use App\Http\Controllers\Organizer\TeamController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\PublicOrganizationController;
use App\Http\Controllers\Scanner\ScannerController;
use App\Http\Controllers\Webhooks\RazorpayWebhookController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Hostinger Fallback Public Storage Route (when storage symlink is missing)
|--------------------------------------------------------------------------
*/
Route::get('/storage/{folder}/{path}', function (string $folder, string $path) {
    $safePath = "{$folder}/{$path}";
    abort_if(str_contains($safePath, '..'), 404);
    abort_unless(Storage::disk('public')->exists($safePath), 404);

    return response()->file(Storage::disk('public')->path($safePath));
})->where('folder', 'qrcodes|banners|branding|photos|uploads')
    ->where('path', '.*');

/*
|--------------------------------------------------------------------------
| Public SaaS Marketing, Contact & Interactive Pricing
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::post('/pricing/calculate', [LandingController::class, 'calculatePrice'])->name('pricing.calculate');
Route::get('/contact', [ContactInquiryController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactInquiryController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');

/*
|--------------------------------------------------------------------------
| Authentication (Admin, Organizer, OTP, Scanner Staff)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:15,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/scanner/login', [AuthController::class, 'showScannerLogin'])->name('scanner.login');
    Route::post('/scanner/login', [AuthController::class, 'scannerLogin'])->middleware('throttle:20,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/verify-otp', [AuthController::class, 'showOtpNotice'])->name('otp.notice');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.verify');
    Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->middleware('throttle:5,1')->name('otp.resend');
});

/*
|--------------------------------------------------------------------------
| Organizer Portal (/org/dashboard, /org/events, /org/leads, /org/profile, ...)
| Registered BEFORE public /org/{slug} so portal paths never collide.
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:organizer', 'tenant'])
    ->prefix('org')
    ->name('organizer.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
        Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
        Route::post('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');
        Route::get('/support', [DashboardController::class, 'support'])->name('support');
        Route::post('/support', [DashboardController::class, 'storeSupport'])->name('support.store');

        // Billing & '+' Plan Scaling
        Route::get('/billing', [BillingController::class, 'index'])->name('billing');
        Route::post('/billing/order', [BillingController::class, 'createOrder'])->name('billing.order');
        Route::post('/billing/verify', [BillingController::class, 'verifyPayment'])->name('billing.verify');

        // Events (create/store guarded by active subscription)
        Route::get('/events', [EventController::class, 'index'])->name('events.index');
        Route::get('/events/create', [EventController::class, 'create'])->middleware('subscribed')->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->middleware('subscribed')->name('events.store');
        Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
        Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
        Route::post('/events/{event}/duplicate', [EventController::class, 'duplicate'])->middleware('subscribed')->name('events.duplicate');
        Route::post('/events/{event}/status', [EventController::class, 'updateStatus'])->name('events.status');

        // Team / Gate Scanner Staff
        Route::get('/team', [TeamController::class, 'index'])->name('team.index');
        Route::post('/team', [TeamController::class, 'store'])->middleware('subscribed')->name('team.store');
        Route::post('/team/{member}/toggle', [TeamController::class, 'toggle'])->name('team.toggle');
        Route::post('/team/{member}/toggle-delete', [TeamController::class, 'toggleDeletePermission'])->name('team.toggle-delete');
        Route::delete('/team/{member}', [TeamController::class, 'destroy'])->name('team.destroy');
    });

/*
|--------------------------------------------------------------------------
| Leads, Approvals & Delegated Lead Deletion (Organizer + Authorized Staff)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:organizer,staff', 'tenant'])
    ->prefix('org')
    ->name('organizer.')
    ->group(function () {
        Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
        Route::post('/leads/approve-all-pending', [LeadController::class, 'approveAllPending'])->middleware('subscribed')->name('leads.approve-all');
        Route::post('/leads/{registration}/approve', [LeadController::class, 'approve'])->middleware('subscribed')->name('leads.approve');
        Route::post('/leads/{registration}/decline', [LeadController::class, 'decline'])->name('leads.decline');
        Route::post('/leads/{registration}/revoke', [LeadController::class, 'revoke'])->name('leads.revoke');
        Route::post('/leads/{registration}/resend', [LeadController::class, 'resendPass'])->name('leads.resend');
        Route::delete('/leads/{registration}', [LeadController::class, 'destroy'])->name('leads.destroy');
        Route::post('/leads/bulk', [LeadController::class, 'bulkAction'])->name('leads.bulk');
        Route::get('/leads/export', [LeadController::class, 'exportCsv'])->name('leads.export');
        Route::post('/leads/followup-noshow', [LeadController::class, 'bulkFollowUpNoShow'])->name('leads.followup');
    });

/*
|--------------------------------------------------------------------------
| Staff Account Profile (/staff/profile)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:staff', 'tenant'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
        Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });

/*
|--------------------------------------------------------------------------
| Backwards-compatible redirects from legacy /dashboard/* to /org/*
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::redirect('/dashboard', '/org/dashboard');
    Route::redirect('/dashboard/settings', '/org/settings');
    Route::redirect('/dashboard/leads', '/org/leads');
    Route::redirect('/dashboard/events', '/org/events');
    Route::redirect('/dashboard/team', '/org/team');
    Route::redirect('/dashboard/billing', '/org/billing');
    Route::redirect('/dashboard/support', '/org/support');
});

/*
|--------------------------------------------------------------------------
| Unique Branded Organizer Public Pages & Visitor Flows
|--------------------------------------------------------------------------
*/
Route::get('/org/{slug}', [PublicOrganizationController::class, 'showOrganizer'])->name('public.organizer');
Route::get('/org/{slug}/event/{eventSlug}', [PublicOrganizationController::class, 'showEvent'])->name('public.event');
Route::post('/org/{slug}/event/{eventSlug}/register', [PublicOrganizationController::class, 'registerVisitor'])
    ->middleware('throttle:30,1')
    ->name('public.event.register');
Route::get('/e/{eventSlug}', [PublicOrganizationController::class, 'shortEventRedirect'])->name('public.event.short');

Route::get('/registration/verify-email/{token}', [PublicOrganizationController::class, 'verifyVisitorEmail'])
    ->name('public.registration.verify-email');
Route::get('/ticket/{registration}', [PublicOrganizationController::class, 'viewTicket'])
    ->name('public.ticket.view');
Route::get('/ticket/{registration}/pdf', [PublicOrganizationController::class, 'downloadTicketPdf'])
    ->name('public.ticket.pdf');
Route::get('/check-in/{token}', [PublicOrganizationController::class, 'checkInLanding'])
    ->name('public.checkin.token');

/*
|--------------------------------------------------------------------------
| Secure Signed Email Approval / Decline Confirmation
|--------------------------------------------------------------------------
*/
Route::get('/approval/review/{token}/{decision}', [ApprovalLinkController::class, 'review'])
    ->name('approval.review');
Route::post('/approval/confirm/{token}', [ApprovalLinkController::class, 'confirm'])
    ->name('approval.confirm');

/*
|--------------------------------------------------------------------------
| Razorpay Webhook (CSRF Exempt)
|--------------------------------------------------------------------------
*/
Route::post('/webhooks/razorpay', [RazorpayWebhookController::class, 'handle'])->name('webhooks.razorpay');

/*
|--------------------------------------------------------------------------
| Mobile Gate QR Scanner (Organizer & Assigned Gate Staff)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:super_admin,organizer,staff', 'tenant'])->group(function () {
    Route::get('/scanner', [ScannerController::class, 'home'])->name('scanner.home');
    Route::get('/scanner/{eventId}', [ScannerController::class, 'show'])->name('scanner.show');
    Route::post('/api/scanner/verify', [ScannerController::class, 'verify'])->name('api.scanner.verify');
    Route::get('/api/scanner/{eventId}/stats', [ScannerController::class, 'stats'])->name('api.scanner.stats');
    Route::get('/api/scanner/{eventId}/search', [ScannerController::class, 'search'])->name('api.scanner.search');
    Route::post('/api/scanner/{eventId}/manual-checkin', [ScannerController::class, 'manualCheckIn'])->name('api.scanner.manual');
});

/*
|--------------------------------------------------------------------------
| Super Admin Platform Control Center (/admin/...)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
        Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/plans', [SuperAdminController::class, 'plans'])->name('plans');
        Route::post('/plans', [SuperAdminController::class, 'storePlan'])->name('plans.store');
        Route::put('/plans/{plan}', [SuperAdminController::class, 'updatePlan'])->name('plans.update');
        Route::get('/tenants', [SuperAdminController::class, 'tenants'])->name('tenants');
        Route::post('/tenants/{organization}/toggle', [SuperAdminController::class, 'toggleTenant'])->name('tenants.toggle');
        Route::get('/settings', [SuperAdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [SuperAdminController::class, 'updateSettings'])->name('settings.update');
        Route::post('/settings/test-email', [SuperAdminController::class, 'testEmail'])->name('settings.test-email');
        Route::get('/operations', [SuperAdminController::class, 'operations'])->name('operations');
        Route::get('/inquiries', [SuperAdminController::class, 'inquiries'])->name('inquiries');
        Route::post('/inquiries/{inquiry}', [SuperAdminController::class, 'updateInquiry'])->name('inquiries.update');
        Route::delete('/inquiries/{inquiry}', [SuperAdminController::class, 'destroyInquiry'])->name('inquiries.destroy');
        Route::post('/coupons', [SuperAdminController::class, 'storeCoupon'])->name('coupons.store');
        Route::post('/tickets/{ticket}/reply', [SuperAdminController::class, 'replyTicket'])->name('tickets.reply');
    });
