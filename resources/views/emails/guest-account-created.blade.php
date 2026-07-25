<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; background: #FFF5FA; padding: 24px;">
    <div style="max-width: 480px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 24px;">
        <h2 style="color: #1A1A1A;">Welcome, {{ $customerName }}!</h2>
        <p style="color: #5C5C5C;">We've created an account for you so you can track your order and shop faster next time.</p>

        <div style="background: #FFBEE6; border-radius: 8px; padding: 16px; margin: 16px 0;">
            <p style="margin: 0; font-size: 14px;"><strong>Email:</strong> {{ $email }}</p>
            <p style="margin: 8px 0 0; font-size: 14px;"><strong>Temporary Password:</strong> {{ $temporaryPassword }}</p>
        </div>

        <p style="color: #5C5C5C; font-size: 14px;">Please log in and change your password as soon as possible.</p>

        <a href="{{ url('/login') }}" style="display: inline-block; margin-top: 16px; background: #FF64BE; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;">
            Log In
        </a>
    </div>
</body>
</html>