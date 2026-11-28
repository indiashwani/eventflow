<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OrganizerOtpMail;
use App\Models\EventTeamMember;
use App\Models\Organization;
use App\Models\Plan;
use App\Models\Setting;
use App\Models\Subscription;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\DynamicMailConfigService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectAfterLogin(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid email or password.']);
        }

        $user = Auth::user();
        if (! $user->is_active) {
            Auth::logout();
            return back()->withErrors(['email' => 'Your account has been suspended.']);
        }

        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);

        return $this->redirectAfterLogin($user);
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectAfterLogin(Auth::user());
        }

        $trialDays = (int) Setting::getValue('trial_retention_days', 5);
        $trialVisitors = (int) Setting::getValue('trial_max_visitors', 10);

        return view('auth.register', compact('trialDays', 'trialVisitors'));
    }

    public function register(Request $request, DynamicMailConfigService $mailConfigService)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'organization_name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:100', 'alpha_dash', 'unique:organizations,slug', Rule::notIn(Organization::reservedSlugs())],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:25'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'start_mode' => ['nullable', 'in:trial,paid'],
        ]);

        $baseSlug = Str::slug($validated['slug'] ?: $validated['organization_name']);
        $slug = $baseSlug ?: 'org-'.Str::lower(Str::random(6));
        $suffix = 1;
        while (Organization::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        $otpCode = (string) random_int(100000, 999999);

        $user = DB::transaction(function () use ($validated, $slug, $otpCode) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => strtolower($validated['email']),
                'phone' => $validated['phone'],
                'role' => 'organizer',
                'is_active' => true,
                'otp_code' => $otpCode,
                'otp_expires_at' => now()->addMinutes(30),
                'password' => $validated['password'],
            ]);

            $org = Organization::create([
                'owner_id' => $user->id,
                'name' => $validated['organization_name'],
                'slug' => $slug,
                'contact_email' => strtolower($validated['email']),
                'contact_phone' => $validated['phone'],
                'default_approval_mode' => 'auto',
                'is_active' => true,
            ]);

            if (($validated['start_mode'] ?? 'trial') === 'trial') {
                $trialPlan = Plan::where('is_trial', true)->where('is_active', true)->first();
                if ($trialPlan) {
                    $retentionDays = (int) Setting::getValue('trial_retention_days', $trialPlan->validity_days ?: 5);
                    $maxVisitors = (int) Setting::getValue('trial_max_visitors', $trialPlan->base_visitor_limit ?: 10);

                    Subscription::withoutGlobalScope('organization')->create([
                        'organization_id' => $org->id,
                        'plan_id' => $trialPlan->id,
                        'extra_blocks' => 0,
                        'total_visitor_quota' => $maxVisitors,
                        'used_visitors' => 0,
                        'amount_paid' => 0,
                        'status' => 'active',
                        'is_trial' => true,
                        'starts_at' => now(),
                        'expires_at' => now()->addDays($retentionDays),
                        'trial_ends_at' => now()->addDays($retentionDays),
                    ]);
                }
            }

            AuditLogger::log('organizer.registered', $org, ['slug' => $slug], $org->id, $user->id);

            return $user;
        });

        try {
            $mailConfigService->apply();
            Mail::to($user->email)->send(new OrganizerOtpMail($user, $otpCode));
        } catch (Throwable) {
            // Allow registration to proceed even if local SMTP isn't configured yet
        }

        Auth::login($user);

        if (($validated['start_mode'] ?? 'trial') === 'paid') {
            return redirect()->route('organizer.billing')
                ->with('success', 'Account created! Verify your email OTP or select a monthly plan below.');
        }

        return redirect()->route('otp.notice')
            ->with('info', 'Account created with 5-Day Free Trial! Enter the 6-digit OTP sent to your email.');
    }

    public function showOtpNotice(Request $request)
    {
        $user = $request->user();
        if ($user->email_verified_at !== null) {
            return $this->redirectAfterLogin($user);
        }

        return view('auth.verify-otp', compact('user'));
    }

    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'otp_code' => ['required', 'string', 'size:6'],
        ]);

        $user = $request->user();
        if ($user->otp_code !== $validated['otp_code'] || ($user->otp_expires_at && $user->otp_expires_at->isPast())) {
            return back()->withErrors(['otp_code' => 'Invalid or expired OTP code.']);
        }

        $user->forceFill([
            'email_verified_at' => now(),
            'otp_code' => null,
            'otp_expires_at' => null,
        ])->save();

        return $this->redirectAfterLogin($user)->with('success', 'Email verified successfully!');
    }

    public function resendOtp(Request $request, DynamicMailConfigService $mailConfigService)
    {
        $user = $request->user();
        $otpCode = (string) random_int(100000, 999999);
        $user->forceFill([
            'otp_code' => $otpCode,
            'otp_expires_at' => now()->addMinutes(30),
        ])->save();

        try {
            $mailConfigService->apply();
            Mail::to($user->email)->send(new OrganizerOtpMail($user, $otpCode));
        } catch (Throwable) {
            // Graceful fallback when SMTP is in log mode
        }

        return back()->with('success', 'A fresh 6-digit verification OTP has been sent to your email.');
    }

    public function showScannerLogin()
    {
        return view('auth.scanner-login');
    }

    public function scannerLogin(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'credential' => ['required', 'string'],
        ]);

        $user = User::where('email', strtolower($validated['email']))->first();
        if (! $user || ! $user->is_active) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid scanner credentials.']);
        }

        // Allow login either via user's password OR assigned event 6-digit access PIN
        $passwordMatch = Hash::check($validated['credential'], $user->password);
        $assignment = EventTeamMember::withoutGlobalScope('organization')
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->when(! $passwordMatch, fn ($q) => $q->where('access_pin', $validated['credential']))
            ->first();

        if (! $passwordMatch && ! $assignment) {
            return back()->withInput($request->only('email'))
                ->withErrors(['credential' => 'Incorrect password or scanner access PIN.']);
        }

        Auth::login($user);
        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);

        if ($user->isOrganizer()) {
            $firstEvent = $user->organization?->events()->latest('id')->first();
            if ($firstEvent) {
                return redirect()->route('scanner.show', $firstEvent);
            }

            return redirect()->route('organizer.events.index');
        }

        if ($assignment) {
            return redirect()->route('scanner.show', $assignment->event_id);
        }

        Auth::logout();

        return back()->withErrors(['email' => 'No active event scanner assignment found for this account.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }

    private function redirectAfterLogin(User $user)
    {
        return match ($user->role) {
            'super_admin' => redirect()->route('admin.dashboard'),
            'organizer' => redirect()->route('organizer.dashboard'),
            'staff' => $user->canManageLeads()
                ? redirect()->route('organizer.leads.index')
                : redirect()->route('scanner.home'),
            default => redirect()->route('landing'),
        };
    }
}
