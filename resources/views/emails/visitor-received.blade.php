<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; background:#f8fafc; padding:24px; color:#0f172a;">
<div style="max-width:560px; margin:0 auto; background:#ffffff; border-radius:14px; overflow:hidden; border:1px solid #e2e8f0;">
    @include('emails.partials.org-header', [
        'organization' => $registration->organization,
        'subtitle' => 'Registration Received',
        'title' => $registration->event->title,
    ])
    <div style="padding:26px;">
        <p style="color:#475569; font-size:14px;">Hi {{ $registration->full_name }}, thank you for registering for <strong>{{ $registration->event->title }}</strong>.</p>
        <p style="font-size:13px; background:#f1f5f9; padding:12px; border-radius:8px;">
            <strong>Reference ID:</strong> {{ $registration->reference_code }}<br>
            <strong>Event Date:</strong> {{ $registration->event->event_start_at->format('d M Y, h:i A') }}<br>
            <strong>Venue:</strong> {{ $registration->event->venue_name }}
        </p>
        <p style="font-size:13px; color:#475569;">Once the organizer approves your registration, your official Digital Invitation &amp; PDF QR Pass will be emailed to you within seconds.</p>
    </div>
</div>
</body>
</html>
