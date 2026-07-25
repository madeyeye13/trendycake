<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; background: #FFF5FA; padding: 24px;">
    <div style="max-width: 420px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 24px; text-align: center;">
        <h2 style="color: #1A1A1A;">Hi {{ $name }},</h2>
        <p style="color: #5C5C5C;">Use this code to {{ $purpose }}:</p>
        <div style="font-size: 32px; font-weight: bold; letter-spacing: 8px; color: #FF64BE; margin: 20px 0;">
            {{ $code }}
        </div>
        <p style="color: #5C5C5C; font-size: 13px;">This code expires in 15 minutes. If you didn't request this, you can safely ignore this email.</p>
    </div>
</body>
</html>