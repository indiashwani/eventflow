<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; background:#f1f5f9; padding:24px; color:#0f172a;">
<div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:16px; overflow:hidden; border:1px solid #cbd5e1;">
    @include('emails.partials.org-header', [
        'organization' => $registration->organization,
        'subtitle' => 'Official Event Invitation',
        'title' => $registration->event->title,
    ])
    <div style="padding:26px; text-align:center;">
        <span style="display:inline-block; background:#dcfce7; color:#166534; padding:4px 12px; border-radius:99px; font-size:11px; font-weight:bold;">APPROVED &bull; {{ strtoupper($registration->ticket_category) }} PASS</span>
        <h2 style="margin:12px 0 4px; font-size:20px;">{{ $registration->full_name }}</h2>
        <p style="margin:0; font-size:13px; color:#64748b;">Registration ID: <strong>{{ $registration->reference_code }}</strong></p>

        <div style="margin:20px auto; padding:14px; border:2px solid #e2e8f0; border-radius:12px; display:inline-block; background:#ffffff;">
            <img src="{{ isset($message) && !empty($qrPngBinary) ? $message->embedData($qrPngBinary, 'qr-pass-'.$registration->reference_code.'.png', 'image/png') : $qrDataUri }}"
                 alt="Event QR Pass" width="220" height="220" style="width:220px; height:220px; display:block; margin:0 auto;">
            <p style="margin:8px 0 0; font-size:10px; font-weight:bold; color:#64748b; text-transform:uppercase;">Present this QR at Event Gate</p>
        </div>

        <div style="text-align:left; background:#f8fafc; padding:14px 18px; border-radius:10px; font-size:13px; margin:16px 0;">
            <p style="margin:4px 0;"><strong>Date &amp; Time:</strong> {{ $registration->event->event_start_at->format('D, d M Y • h:i A') }}</p>
            <p style="margin:4px 0;"><strong>Check-in Opens:</strong> {{ $registration->event->checkin_opens_time ?? '08:30 AM' }}</p>
            <p style="margin:4px 0;"><strong>Venue:</strong> {{ $registration->event->venue_name }} {{ $registration->event->city ? '('.$registration->event->city.')' : '' }}</p>
        </div>

        <p style="margin:20px 0;">
            <a href="{{ $ticketViewUrl }}" style="display:inline-block; background:#4f46e5; color:#ffffff; text-decoration:none; padding:12px 22px; border-radius:8px; font-weight:bold; font-size:13px; margin-right:8px;">Open Digital Pass</a>
            @if($registration->event->venue_map_url)
                <a href="{{ $registration->event->venue_map_url }}" style="display:inline-block; background:#0f172a; color:#ffffff; text-decoration:none; padding:12px 18px; border-radius:8px; font-weight:bold; font-size:13px;">Google Maps</a>
            @endif
        </p>
        <p style="font-size:12px; color:#64748b;">Your printable PDF Event Pass is also attached to this email.</p>
    </div>
</div>
</body>
</html>
