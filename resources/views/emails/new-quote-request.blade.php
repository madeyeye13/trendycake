<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; background: #FFF5FA; padding: 24px;">
    <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 24px;">
        <h2 style="color: #1A1A1A;">New Quote Request</h2>
        <p style="color: #5C5C5C;">A customer requested a quote for <strong>{{ $quoteRequest->product->name }}</strong>.</p>

        <table style="width: 100%; margin-top: 16px; border-collapse: collapse;">
            <tr><td style="padding: 6px 0; color: #5C5C5C; width: 140px;">Name</td><td style="padding: 6px 0;">{{ $quoteRequest->customer_name ?? '—' }}</td></tr>
            <tr><td style="padding: 6px 0; color: #5C5C5C;">Email</td><td style="padding: 6px 0;">{{ $quoteRequest->customer_email ?? '—' }}</td></tr>
            <tr><td style="padding: 6px 0; color: #5C5C5C;">Phone</td><td style="padding: 6px 0;">{{ $quoteRequest->customer_phone ?? '—' }}</td></tr>
            <tr><td style="padding: 6px 0; color: #5C5C5C;">Occasion</td><td style="padding: 6px 0;">{{ $quoteRequest->occasion ?? '—' }}</td></tr>
            <tr><td style="padding: 6px 0; color: #5C5C5C;">Guest Count</td><td style="padding: 6px 0;">{{ $quoteRequest->guest_count ?? '—' }}</td></tr>
            <tr><td style="padding: 6px 0; color: #5C5C5C;">Tiers</td><td style="padding: 6px 0;">{{ $quoteRequest->tier_count ?? '—' }}</td></tr>
            <tr><td style="padding: 6px 0; color: #5C5C5C;">Budget</td><td style="padding: 6px 0;">{{ $quoteRequest->budget ? '₦' . number_format($quoteRequest->budget, 2) : '—' }}</td></tr>
            <tr><td style="padding: 6px 0; color: #5C5C5C;">Delivery Date</td><td style="padding: 6px 0;">{{ $quoteRequest->delivery_date?->format('M j, Y') ?? '—' }}</td></tr>
        </table>

        @if($quoteRequest->notes)
            <div style="margin-top: 16px; padding: 12px; background: #FFBEE6; border-radius: 8px;">
                <p style="margin: 0; font-size: 14px; color: #1A1A1A;">{{ $quoteRequest->notes }}</p>
            </div>
        @endif

        <a href="{{ url('/admin') }}" style="display: inline-block; margin-top: 20px; background: #FF64BE; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;">
            View in Admin
        </a>
    </div>
</body>
</html>