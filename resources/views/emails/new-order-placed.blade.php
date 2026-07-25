<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; background: #FFF5FA; padding: 24px;">
    <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 24px;">
        <h2 style="color: #1A1A1A;">New Order Received!</h2>
        <p style="color: #5C5C5C;">A new order has been paid and is ready for processing.</p>

        <table style="width: 100%; margin-top: 12px; border-collapse: collapse;">
            <tr><td style="padding: 6px 0; color: #5C5C5C; width: 150px;">Order Number</td><td style="padding: 6px 0; font-weight: bold;">{{ $order->order_number }}</td></tr>
            <tr><td style="padding: 6px 0; color: #5C5C5C;">Customer</td><td style="padding: 6px 0;">{{ $order->customer_name }}</td></tr>
            <tr><td style="padding: 6px 0; color: #5C5C5C;">Phone</td><td style="padding: 6px 0;">{{ $order->customer_phone }}</td></tr>
            <tr><td style="padding: 6px 0; color: #5C5C5C;">Delivery Date</td><td style="padding: 6px 0;">{{ $order->delivery_date?->format('M j, Y') ?? '—' }}</td></tr>
            <tr><td style="padding: 6px 0; color: #5C5C5C;">Delivery Address</td><td style="padding: 6px 0;">{{ $order->street_address }}, {{ $order->city }}, {{ $order->state }}, {{ $order->country }}</td></tr>
            <tr><td style="padding: 6px 0; color: #5C5C5C;">Payment Method</td><td style="padding: 6px 0;">{{ ucfirst($order->payment_method) }}</td></tr>
        </table>

        <div style="margin-top: 16px; padding-top: 12px; border-top: 1px solid #eee;">
            @foreach($order->items as $item)
                <div style="display: flex; justify-content: space-between; font-size: 14px; padding: 4px 0;">
                    <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                    <span>₦{{ number_format($item->line_total, 2) }}</span>
                </div>
                @if($item->selections_display)
                    <p style="font-size: 12px; color: #5C5C5C; margin: 0 0 6px;">
                        {{ collect($item->selections_display)->map(fn($s) => "{$s['group']}: {$s['value']}")->join(', ') }}
                    </p>
                @endif
            @endforeach
        </div>

        @if($order->order_notes)
            <div style="margin-top: 12px; padding: 10px; background: #FFBEE6; border-radius: 8px; font-size: 14px;">
                <strong>Notes:</strong> {{ $order->order_notes }}
            </div>
        @endif

        <p style="margin-top: 16px; font-size: 18px; font-weight: bold; text-align: right;">
            Total: ₦{{ number_format($order->total, 2) }}
        </p>

        <a href="{{ url('/admin/orders') }}" style="display: inline-block; margin-top: 16px; background: #FF64BE; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;">
            View in Admin
        </a>
    </div>
</body>
</html>