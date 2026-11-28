<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Helvetica, Arial, sans-serif; color: #0f172a; margin: 0; padding: 24px; background: #ffffff; }
        .card { border: 2px solid #1e1b4b; border-radius: 12px; overflow: hidden; }
        .header { background: #1e1b4b; color: #ffffff; padding: 22px; text-align: center; }
        .header h1 { margin: 6px 0 4px; font-size: 22px; }
        .body { padding: 24px; text-align: center; }
        .badge { display: inline-block; background: #dcfce7; color: #166534; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .qr-box { margin: 20px auto; padding: 14px; border: 1px solid #cbd5e1; width: 220px; border-radius: 10px; }
        .details { width: 100%; border-collapse: collapse; margin-top: 18px; text-align: left; font-size: 12px; }
        .details td { padding: 8px 10px; border-bottom: 1px solid #e2e8f0; }
        .label { color: #64748b; font-weight: bold; width: 35%; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <div style="font-size:10px; letter-spacing:2px; text-transform:uppercase; color:#a5b4fc;">OFFICIAL EVENT PASS</div>
            <h1>{{ $event->title }}</h1>
            <div style="font-size:12px; color:#cbd5e1;">{{ $organization->name }}</div>
        </div>
        <div class="body">
            <span class="badge">{{ strtoupper($registration->ticket_category) }} PASS &bull; APPROVED</span>
            <h2 style="margin:12px 0 4px;">{{ $registration->full_name }}</h2>
            <div style="font-size:12px; color:#475569;">Ticket ID: <strong>{{ $registration->reference_code }}</strong></div>

            <div class="qr-box">
                <img src="{{ $qrDataUri }}" style="width:200px; height:200px;" alt="QR Pass">
                <div style="font-size:10px; color:#64748b; margin-top:6px;">SCAN AT ENTRY GATE</div>
            </div>

            <table class="details">
                <tr><td class="label">Date &amp; Time</td><td>{{ $event->event_start_at->format('D, d M Y • h:i A') }}</td></tr>
                <tr><td class="label">Gate Opens</td><td>{{ $event->checkin_opens_time ?? '08:30 AM' }}</td></tr>
                <tr><td class="label">Venue</td><td>{{ $event->venue_name }} {{ $event->city ? '('.$event->city.')' : '' }}</td></tr>
                <tr><td class="label">Email</td><td>{{ $registration->email }}</td></tr>
                <tr><td class="label">Mobile</td><td>{{ $registration->phone }}</td></tr>
                @if($registration->company)
                    <tr><td class="label">Company</td><td>{{ $registration->company }}</td></tr>
                @endif
            </table>
        </div>
    </div>
</body>
</html>
