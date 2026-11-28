<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; background:#f8fafc; padding:24px; color:#0f172a;">
<div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:14px; overflow:hidden; border:1px solid #e2e8f0;">
    @include('emails.partials.org-header', [
        'organization' => $registration->organization,
        'subtitle' => 'New Registration — Action Required',
        'title' => $registration->event->title,
    ])
    <div style="padding:24px 26px;">
        <p style="font-size:14px; color:#334155;">A new visitor has registered and is awaiting your approval:</p>
        <table style="width:100%; border-collapse:collapse; font-size:13px; margin:16px 0; background:#f8fafc; border-radius:8px;">
            <tr><td style="padding:8px 12px; color:#64748b;">Reference ID</td><td style="padding:8px 12px; font-weight:bold;">{{ $registration->reference_code }}</td></tr>
            <tr><td style="padding:8px 12px; color:#64748b;">Name</td><td style="padding:8px 12px; font-weight:bold;">{{ $registration->full_name }}</td></tr>
            <tr><td style="padding:8px 12px; color:#64748b;">Email</td><td style="padding:8px 12px;">{{ $registration->email }}</td></tr>
            <tr><td style="padding:8px 12px; color:#64748b;">Mobile</td><td style="padding:8px 12px;">{{ $registration->phone }}</td></tr>
            @if($registration->company)<tr><td style="padding:8px 12px; color:#64748b;">Company</td><td style="padding:8px 12px;">{{ $registration->company }}</td></tr>@endif
        </table>
        <p style="margin:22px 0;">
            <a href="{{ $approveConfirmUrl }}" style="display:inline-block; background:#059669; color:#ffffff; text-decoration:none; padding:12px 22px; border-radius:8px; font-weight:bold; font-size:14px; margin-right:10px;">Approve &amp; Send QR Pass</a>
            <a href="{{ $declineConfirmUrl }}" style="display:inline-block; background:#dc2626; color:#ffffff; text-decoration:none; padding:12px 22px; border-radius:8px; font-weight:bold; font-size:14px;">Decline</a>
        </p>
        <p style="font-size:11px; color:#94a3b8;">Clicking a button opens a secure single-use confirmation screen to prevent accidental clicks.</p>
    </div>
</div>
</body>
</html>
