<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; background: #FFF5FA; padding: 24px;">
    <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 24px;">
        <h2 style="color: #1A1A1A;">Thank you, {{ $order->customer_name }}!</h2>
        <p style="color: #5C5C5C;">Your order has been confirmed and payment received.</p>

        <p style="font-size: 14px; color: #1A1A1A;"><strong>Order Number:</strong> {{ $order->order_number }}</p>
        <p style="font-size: 14px; color: #1A1A1A;"><strong>Delivery Date:</strong> {{ $order->delivery_date?->format('M j, Y') ?? 'To be confirmed' }}</p>

        <table style="width: 100%; margin-top: 16px; border-collapse: collapse;">
            @foreach($order->items as $item)
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee; font-size: 14px;">
                        {{ $item->product_name }} × {{ $item->quantity }}
                    </td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee; font-size: 14px; text-align: right;">
                        ₦{{ number_format($item->line_total, 2) }}
                    </td>
                </tr>
            @endforeach
        </table>

        <p style="margin-top: 16px; font-size: 16px; font-weight: bold; text-align: right;">
            Total: ₦{{ number_format($order->total, 2) }}
        </p>

        <p style="color: #5C5C5C; font-size: 14px; margin-top: 16px;">We'll notify you when your order ships.</p>
    </div>
</body>
</html>