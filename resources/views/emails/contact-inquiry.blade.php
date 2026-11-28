<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; background:#f8fafc; padding:24px; color:#0f172a;">
<div style="max-width:600px; margin:0 auto; background:#ffffff; border:3px solid #0f172a;">
    <div style="background:#0f172a; color:#ffffff; padding:22px 26px; border-bottom:4px solid #4f46e5;">
        <p style="margin:0; font-size:11px; text-transform:uppercase; letter-spacing:2px; color:#a5b4fc; font-weight:bold;">New Website Contact Inquiry</p>
        <h2 style="margin:6px 0 0; font-size:20px;">{{ $inquiry->name }}</h2>
    </div>
    <div style="padding:24px 26px;">
        <table style="width:100%; border-collapse:collapse; font-size:13px; margin-bottom:18px;">
            <tr><td style="padding:8px 10px; border:1px solid #cbd5e1; background:#f8fafc; font-weight:bold; width:35%;">Full Name</td><td style="padding:8px 10px; border:1px solid #cbd5e1;">{{ $inquiry->name }}</td></tr>
            <tr><td style="padding:8px 10px; border:1px solid #cbd5e1; background:#f8fafc; font-weight:bold;">Email</td><td style="padding:8px 10px; border:1px solid #cbd5e1;">{{ $inquiry->email }}</td></tr>
            <tr><td style="padding:8px 10px; border:1px solid #cbd5e1; background:#f8fafc; font-weight:bold;">Phone</td><td style="padding:8px 10px; border:1px solid #cbd5e1;">{{ $inquiry->phone }}</td></tr>
            <tr><td style="padding:8px 10px; border:1px solid #cbd5e1; background:#f8fafc; font-weight:bold;">Event Type</td><td style="padding:8px 10px; border:1px solid #cbd5e1;">{{ $inquiry->event_type ?: 'Not specified' }}</td></tr>
            <tr><td style="padding:8px 10px; border:1px solid #cbd5e1; background:#f8fafc; font-weight:bold;">Preferred Date</td><td style="padding:8px 10px; border:1px solid #cbd5e1;">{{ $inquiry->event_date?->format('d M Y') ?? 'Not specified' }}</td></tr>
            @if($inquiry->estimated_visitors)
                <tr><td style="padding:8px 10px; border:1px solid #cbd5e1; background:#f8fafc; font-weight:bold;">Estimated Visitors</td><td style="padding:8px 10px; border:1px solid #cbd5e1;">{{ $inquiry->estimated_visitors }}</td></tr>
            @endif
            <tr><td style="padding:8px 10px; border:1px solid #cbd5e1; background:#f8fafc; font-weight:bold;">Source</td><td style="padding:8px 10px; border:1px solid #cbd5e1;">{{ strtoupper($inquiry->source_page) }}</td></tr>
        </table>
        <div style="background:#f8fafc; border:2px solid #0f172a; padding:14px; font-size:13px; line-height:1.6;">
            <strong style="display:block; margin-bottom:6px; text-transform:uppercase; font-size:11px; color:#4f46e5;">Message</strong>
            {{ $inquiry->message }}
        </div>
        <p style="margin:20px 0 0;">
            <a href="{{ route('admin.inquiries') }}" style="display:inline-block; background:#4f46e5; color:#ffffff; text-decoration:none; padding:12px 20px; font-weight:bold; font-size:13px; border:2px solid #0f172a;">
                View in Super Admin Panel
            </a>
        </p>
    </div>
</div>
</body>
</html>
