<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; background:#f8fafc; padding:24px; color:#0f172a;">
<div style="max-width:560px; margin:0 auto; background:#ffffff; border-radius:14px; overflow:hidden; border:1px solid #e2e8f0;">
    @include('emails.partials.org-header', [
        'organization' => $registration->organization,
        'subtitle' => 'Registration Update',
        'title' => $registration->event->title,
    ])
    <div style="padding:26px;">
        <p style="color:#475569; font-size:14px;">Dear {{ $registration->full_name }},</p>
        <p style="color:#475569; font-size:14px;">Thank you for your interest in <strong>{{ $registration->event->title }}</strong>. Unfortunately, your registration (<code>{{ $registration->reference_code }}</code>) could not be approved at this time.</p>
        @if($registration->decline_reason)
            <p style="font-size:13px; background:#fef2f2; padding:10px 14px; border-radius:8px; color:#991b1b;">Note: {{ $registration->decline_reason }}</p>
        @endif
        <p style="font-size:13px; color:#64748b;">Warm regards,<br>{{ $registration->organization->name }}</p>
    </div>
</div>
</body>
</html>
