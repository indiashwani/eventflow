<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; background:#f1f5f9; padding:24px; color:#0f172a;">
<div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:16px; overflow:hidden; border:1px solid #cbd5e1;">
    @include('emails.partials.org-header', [
        'organization' => $registration->organization,
        'subtitle' => $stageLabel,
        'title' => $headline,
    ])
    <div style="padding:24px; text-align:center;">
        <p style="font-size:14px; color:#334155;">Hi <strong>{{ $registration->full_name }}</strong>, keep your QR pass ready for <strong>{{ $registration->event->title }}</strong>.</p>
        <div style="margin:18px auto; padding:12px; border:1px solid #e2e8f0; border-radius:12px; display:inline-block; background:#ffffff;">
            <img src="{{ isset($message) && !empty($qrPngBinary) ? $message->embedData($qrPngBinary, 'qr-reminder-'.$registration->reference_code.'.png', 'image/png') : $qrDataUri }}"
                 alt="QR Code" width="200" height="200" style="width:200px; height:200px; display:block; margin:0 auto;">
            <p style="margin:6px 0 0; font-size:11px; font-weight:bold; color:#475569;">{{ $registration->reference_code }}</p>
        </div>
        <div style="text-align:left; background:#f8fafc; padding:14px; border-radius:10px; font-size:13px; margin:14px 0;">
            <p style="margin:4px 0;"><strong>Event Date:</strong> {{ $registration->event->event_start_at->format('D, d M Y • h:i A') }}</p>
            <p style="margin:4px 0;"><strong>Gate Reporting Time:</strong> {{ $registration->event->checkin_opens_time ?? '08:30 AM' }}</p>
            <p style="margin:4px 0;"><strong>Venue:</strong> {{ $registration->event->venue_name }}</p>
        </div>
        <p style="margin:18px 0;">
            <a href="{{ $ticketViewUrl }}" style="display:inline-block; background:#4f46e5; color:#ffffff; text-decoration:none; padding:11px 20px; border-radius:8px; font-weight:bold; font-size:13px; margin-right:8px;">View Full Ticket</a>
            @if($registration->event->venue_map_url)
                <a href="{{ $registration->event->venue_map_url }}" style="display:inline-block; background:#0f172a; color:#ffffff; text-decoration:none; padding:11px 18px; border-radius:8px; font-weight:bold; font-size:13px;">Venue Google Map</a>
            @endif
        </p>
    </div>
</div>
</body>
</html>
