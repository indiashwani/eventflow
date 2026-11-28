<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; background:#f8fafc; padding:24px; color:#0f172a;">
<div style="max-width:560px; margin:0 auto; background:#ffffff; border-radius:14px; overflow:hidden; border:1px solid #e2e8f0;">
    @include('emails.partials.org-header', [
        'organization' => $registration->organization,
        'subtitle' => 'Email Verification',
        'title' => $registration->event->title,
    ])
    <div style="padding:26px;">
        <p style="color:#475569; font-size:14px;">Hi {{ $registration->full_name }}, please verify your email address for registration <strong>{{ $registration->reference_code }}</strong>.</p>
        <p style="margin:24px 0;">
            <a href="{{ $verifyUrl }}" style="display:inline-block; background:#4f46e5; color:#ffffff; text-decoration:none; padding:12px 22px; border-radius:8px; font-weight:bold; font-size:14px;">Verify Email Address</a>
        </p>
    </div>
</div>
</body>
</html>
