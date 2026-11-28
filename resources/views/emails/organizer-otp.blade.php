<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; background:#f8fafc; padding:24px; color:#0f172a;">
<div style="max-width:560px; margin:0 auto; background:#ffffff; border-radius:12px; padding:28px; border:1px solid #e2e8f0;">
    <h2 style="margin:0 0 8px;">Verify Your Organizer Account</h2>
    <p style="color:#475569; font-size:14px;">Hi {{ $user->name }}, use the 6-digit OTP below to verify your email address:</p>
    <div style="margin:20px 0; padding:16px; background:#eef2ff; border-radius:10px; text-align:center; font-size:28px; font-weight:bold; letter-spacing:8px; color:#4338ca;">
        {{ $otpCode }}
    </div>
    <p style="font-size:12px; color:#64748b;">This OTP expires in 30 minutes.</p>
</div>
</body>
</html>
