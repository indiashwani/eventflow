<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; background:#f8fafc; padding:24px; color:#0f172a;">
<div style="max-width:560px; margin:0 auto; background:#ffffff; border-radius:12px; padding:28px; border:1px solid #e2e8f0;">
    <h2 style="margin:0 0 8px;">Your {{ $retentionDays }}-Day Free Trial Data Has Been Purged</h2>
    <p style="color:#475569; font-size:14px;">Hi {{ $organization->owner?->name ?? $organization->name }},</p>
    <p style="color:#475569; font-size:14px;">Your {{ $retentionDays }}-day Free Trial for <strong>{{ $organization->name }}</strong> has ended, and per our trial retention policy, all trial events, visitor leads, QR passes, and scan logs have been permanently deleted.</p>
    <p style="margin:22px 0;">
        <a href="{{ route('organizer.billing') }}" style="display:inline-block; background:#4f46e5; color:#ffffff; text-decoration:none; padding:12px 22px; border-radius:8px; font-weight:bold; font-size:14px;">Upgrade to Monthly Plan</a>
    </p>
</div>
</body>
</html>
