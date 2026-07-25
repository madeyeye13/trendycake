<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FlutterwaveGateway implements PaymentGatewayInterface
{
    protected string $secretKey;
    protected string $baseUrl;

    public function __construct()
{
    $this->secretKey = config('services.flutterwave.secret_key') ?? '';
    $this->baseUrl = config('services.flutterwave.base_url');

    if (empty($this->secretKey)) {
        throw new \RuntimeException('Flutterwave secret key is not configured. Please set FLUTTERWAVE_SECRET_KEY in your .env file.');
    }
}

    public function initialize(Order $order): string
    {
        $response = Http::withToken($this->secretKey)
            ->post("{$this->baseUrl}/payments", [
                'tx_ref' => $order->order_number,
                'amount' => (string) $order->total,
                'currency' => 'NGN',
                'redirect_url' => route('checkout.callback', ['gateway' => 'flutterwave']),
                'customer' => [
                    'email' => $order->customer_email,
                    'name' => $order->customer_name,
                    'phonenumber' => $order->customer_phone,
                ],
                'meta' => [
                    'order_id' => $order->id,
                ],
            ]);

        if (! $response->successful() || $response->json('status') !== 'success') {
            Log::error('Flutterwave initialize failed', ['order' => $order->order_number, 'response' => $response->body()]);
            throw new \RuntimeException('Unable to initialize Flutterwave payment. Please try again.');
        }

        return $response->json('data.link');
    }

    public function verify(string $reference): array
    {
        // Flutterwave verifies by transaction ID, not tx_ref directly — we search by tx_ref first
        $searchResponse = Http::withToken($this->secretKey)
            ->get("{$this->baseUrl}/transactions", ['tx_ref' => $reference]);

        $transactionId = $searchResponse->json('data.0.id');

        if (! $transactionId) {
            Log::error('Flutterwave transaction not found', ['reference' => $reference]);
            return ['successful' => false, 'amount' => 0, 'raw' => []];
        }

        $verifyResponse = Http::withToken($this->secretKey)
            ->get("{$this->baseUrl}/transactions/{$transactionId}/verify");

        if (! $verifyResponse->successful()) {
            Log::error('Flutterwave verify failed', ['reference' => $reference, 'response' => $verifyResponse->body()]);
            return ['successful' => false, 'amount' => 0, 'raw' => []];
        }

        $data = $verifyResponse->json('data');

        return [
            'successful' => $data['status'] === 'successful',
            'amount' => (float) ($data['amount'] ?? 0),
            'raw' => $data,
        ];
    }

    public function refund(string $reference, float $amount): array
{
    $searchResponse = Http::withToken($this->secretKey)
        ->get("{$this->baseUrl}/transactions", ['tx_ref' => $reference]);

    $transactionId = $searchResponse->json('data.0.id');

    if (! $transactionId) {
        return ['successful' => false, 'raw' => []];
    }

    $response = Http::withToken($this->secretKey)
        ->post("{$this->baseUrl}/transactions/{$transactionId}/refund", [
            'amount' => $amount,
        ]);

    if (! $response->successful()) {
        Log::error('Flutterwave refund failed', ['reference' => $reference, 'response' => $response->body()]);
        return ['successful' => false, 'raw' => $response->json() ?? []];
    }

    return ['successful' => true, 'raw' => $response->json()];
}
}