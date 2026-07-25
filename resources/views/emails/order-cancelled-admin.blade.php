<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; background: #FFF5FA; padding: 24px;">
    <div style="max-width: 480px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 24px;">
        <h2 style="color: #1A1A1A;">Order Cancelled</h2>
        <p><strong>{{ $order->order_number }}</strong> — {{ $order->customer_name }} ({{ $order->customer_email }})</p>
        <p style="color: #5C5C5C;">Total: ₦{{ number_format($order->total, 2) }}</p>

        @if($refundOutcome['attempted'] && ! $refundOutcome['successful'])
            <div style="margin-top: 12px; padding: 12px; background: #FEE2E2; border-radius: 8px; color: #991B1B;">
                <strong>⚠ Refund failed automatically.</strong> Please process this refund manually via your {{ ucfirst($order->payment_method) }} dashboard.
            </div>
        @elseif($refundOutcome['successful'])
            <p style="color: #16A34A;">Refund was processed successfully.</p>
        @endif
    </div>
</body>
</html>