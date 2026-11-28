@extends('layouts.dashboard')

@section('page_title', 'Platform Settings (Razorpay, SMTP, Free Trial & GST)')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
        @csrf

        <div>
            <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-200 pb-2 mb-4">General &amp; Free Trial Rules</h2>
            <div class="grid sm:grid-cols-4 gap-4 text-xs">
                <div class="sm:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1">Platform Brand Name</label>
                    <input type="text" name="site_name" value="{{ $general['site_name'] ?? 'EventFlow SaaS' }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">GST (%)</label>
                    <input type="number" step="0.1" name="gst_percentage" value="{{ $general['gst_percentage'] ?? 18 }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Trial Max Visitors</label>
                    <input type="number" name="trial_max_visitors" value="{{ $trial['trial_max_visitors'] ?? 10 }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Trial Retention (Days)</label>
                    <input type="number" name="trial_retention_days" value="{{ $trial['trial_retention_days'] ?? 5 }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        <div>
            <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-200 pb-2 mb-2">Razorpay Payment Gateway (Encrypted)</h2>
            <p class="text-xs text-slate-500 mb-4">Webhook Endpoint URL: <code class="bg-slate-100 px-2 py-0.5 rounded text-indigo-700">{{ route('webhooks.razorpay') }}</code></p>
            <div class="grid sm:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Razorpay Key ID</label>
                    <input type="text" name="razorpay_key_id" placeholder="{{ !empty($payment['razorpay_key_id']) ? '•••••••• (Configured)' : 'rzp_live_...' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Razorpay Key Secret</label>
                    <input type="password" name="razorpay_key_secret" placeholder="{{ !empty($payment['razorpay_key_secret']) ? '•••••••• (Configured)' : 'Enter secret' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Webhook Secret</label>
                    <input type="password" name="razorpay_webhook_secret" placeholder="{{ !empty($payment['razorpay_webhook_secret']) ? '•••••••• (Configured)' : 'Webhook secret' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        <div>
            <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-200 pb-2 mb-4">SMTP Mailer Settings (Hostinger / Resend / SES)</h2>
            <div class="grid sm:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">SMTP Host</label>
                    <input type="text" name="mail_host" value="{{ $mail['mail_host'] ?? '' }}" placeholder="smtp.hostinger.com" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">SMTP Port</label>
                    <input type="number" name="mail_port" value="{{ $mail['mail_port'] ?? 465 }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Encryption</label>
                    <select name="mail_encryption" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="ssl" {{ ($mail['mail_encryption'] ?? '') === 'ssl' ? 'selected' : '' }}>SSL (465)</option>
                        <option value="tls" {{ ($mail['mail_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS (587)</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">SMTP Username</label>
                    <input type="text" name="mail_username" value="{{ $mail['mail_username'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">SMTP Password</label>
                    <input type="password" name="mail_password" placeholder="{{ !empty($mail['mail_password']) ? '•••••••• (Encrypted)' : 'Password' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">From Email</label>
                    <input type="email" name="mail_from_address" value="{{ $mail['mail_from_address'] ?? '' }}" placeholder="noreply@yourdomain.com" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm">Save All Encrypted Settings</button>
    </form>

    <div class="lg:col-span-4 space-y-6">
        <form method="POST" action="{{ route('admin.settings.test-email') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            @csrf
            <h3 class="font-extrabold text-slate-900">Test SMTP Mailer</h3>
            <p class="text-xs text-slate-500">Verify Hostinger SMTP or transactional email delivery right from the Admin UI.</p>
            <input type="email" name="test_email" required placeholder="your@email.com" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <button type="submit" class="w-full py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold">Send Test Email</button>
        </form>
    </div>
</div>
@endsection
