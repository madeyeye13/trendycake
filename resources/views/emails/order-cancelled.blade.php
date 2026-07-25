<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; background: #FFF5FA; padding: 24px;">
    <div style="max-width: 480px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 24px;">
        <h2 style="color: #1A1A1A;">Order Cancelled</h2>
        <p style="color: #5C5C5C;">Your order <strong>{{ $order->order_number }}</strong> has been cancelled.</p>
        @if($refundAttempted)
            <p style="color: #5C5C5C;">A refund of ₦{{ number_format($order->total, 2) }} has been initiated and should reflect within 5–10 business days, depending on your bank.</p>
        @endif
        <p style="color: #5C5C5C; font-size: 14px;">If you have any questions, feel free to reach out to us.</p>
    </div>
</body>
</html>