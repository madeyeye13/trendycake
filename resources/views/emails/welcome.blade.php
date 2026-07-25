<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; background: #FFF5FA; padding: 24px;">
    <div style="max-width: 480px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 24px; text-align: center;">
        <h2 style="color: #1A1A1A;">Welcome, {{ $user->name }}! 🎂</h2>
        <p style="color: #5C5C5C;">Your account is verified and ready to go. We're so glad to have you as part of the Trendy Cake Affairs family.</p>
        <p style="color: #5C5C5C;">Browse our custom cakes, track your orders, and enjoy a faster checkout every time you shop with us.</p>
        <a href="{{ url('/shop') }}" style="display: inline-block; margin-top: 16px; background: #FF64BE; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: bold;">
            Start Shopping
        </a>
    </div>
</body>
</html>