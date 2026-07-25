<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderFulfillmentService;
use App\Services\Payments\PaymentGatewayFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    public function paystack(Request $request)
    {
        $signature = $request->header('x-paystack-signature');
        $expectedSignature = hash_hmac('sha512', $request->getContent(), config('services.paystack.secret_key'));

        if (! $signature || ! hash_equals($expectedSignature, $signature)) {
            Log::warning('Paystack webhook: invalid signature');
            return response()->json(['status' => 'invalid signature'], 401);
        }

        $reference = $request->input('data.reference');

        return $this->handleConfirmedPayment('paystack', $reference);
    }

    public function flutterwave(Request $request)
    {
        $signature = $request->header('verif-hash');
        $expectedSecret = config('services.flutterwave.secret_key'); // Flutterwave uses a static secret hash header, not HMAC

        // Flutterwave's webhook secret is configured separately in their dashboard as a plain string match
        if (! $signature || $signature !== config('services.flutterwave.webhook_secret')) {
            Log::warning('Flutterwave webhook: invalid signature');
            return response()->json(['status' => 'invalid signature'], 401);
        }

        $reference = $request->input('data.tx_ref');

        return $this->handleConfirmedPayment('flutterwave', $reference);
    }

    protected function handleConfirmedPayment(string $gatewayName, ?string $reference)
    {
        if (! $reference) {
            return response()->json(['status' => 'missing reference'], 400);
        }

        $order = Order::where('order_number', $reference)->first();

        if (! $order) {
            Log::warning("{$gatewayName} webhook: order not found", ['reference' => $reference]);
            return response()->json(['status' => 'order not found'], 404);
        }

        // Idempotency guard — if already paid, do nothing further (webhooks can fire more than once)
        if ($order->status->value === 'paid') {
            return response()->json(['status' => 'already processed']);
        }

        // Never trust the webhook payload alone — re-verify directly against the gateway's own API
        $gateway = PaymentGatewayFactory::make($gatewayName);
        $result = $gateway->verify($reference);

        if (! $result['successful']) {
            $order->update(['status' => 'failed']);
            Payment::where('order_id', $order->id)->where('gateway', $gatewayName)->update(['status' => 'failed', 'gateway_response' => $result['raw']]);

            return response()->json(['status' => 'payment not successful']);
        }

        // Amount integrity check — confirm the verified amount matches what we expect, within a small tolerance for rounding
        if (abs($result['amount'] - (float) $order->total) > 1.0) {
            Log::error("{$gatewayName} webhook: amount mismatch", [
                'order' => $order->order_number,
                'expected' => $order->total,
                'received' => $result['amount'],
            ]);
            return response()->json(['status' => 'amount mismatch — flagged for manual review'], 400);
        }

        Payment::where('order_id', $order->id)
            ->where('gateway', $gatewayName)
            ->update(['status' => 'successful', 'gateway_response' => $result['raw'], 'paid_at' => now()]);

        app(OrderFulfillmentService::class)->markAsPaid($order);

        return response()->json(['status' => 'success']);
    }
}