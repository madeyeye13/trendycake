<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaystackGateway implements PaymentGatewayInterface
{
    protected string $secretKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->secretKey = config('services.paystack.secret_key') ?? '';
        $this->baseUrl = config('services.paystack.base_url');

        if (empty($this->secretKey)) {
            throw new \RuntimeException('Paystack secret key is not configured. Please set PAYSTACK_SECRET_KEY in your .env file.');
        }
    }

    public function initialize(Order $order): string
    {
        $response = Http::withToken($this->secretKey)
            ->post("{$this->baseUrl}/transaction/initialize", [
                'email' => $order->customer_email,
                'amount' => (int) round($order->total * 100), // Paystack expects kobo
                'reference' => $order->order_number,
                'callback_url' => route('checkout.callback', ['gateway' => 'paystack']),
                'metadata' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                ],
            ]);

        if (! $response->successful() || ! $response->json('status')) {
            Log::error('Paystack initialize failed', ['order' => $order->order_number, 'response' => $response->body()]);
            throw new \RuntimeException('Unable to initialize Paystack payment. Please try again.');
        }

        return $response->json('data.authorization_url');
    }

    public function verify(string $reference): array
    {
        $response = Http::withToken($this->secretKey)
            ->get("{$this->baseUrl}/transaction/verify/{$reference}");

        if (! $response->successful()) {
            Log::error('Paystack verify failed', ['reference' => $reference, 'response' => $response->body()]);
            return ['successful' => false, 'amount' => 0, 'raw' => $response->json() ?? []];
        }

        $data = $response->json('data');

        return [
            'successful' => $data['status'] === 'success',
            'amount' => ($data['amount'] ?? 0) / 100, // convert back from kobo
            'raw' => $data,
        ];
    }

    public function refund(string $reference, float $amount): array
{
    $response = Http::withToken($this->secretKey)
        ->post("{$this->baseUrl}/refund", [
            'transaction' => $reference,
            'amount' => (int) round($amount * 100),
        ]);

    if (! $response->successful()) {
        Log::error('Paystack refund failed', ['reference' => $reference, 'response' => $response->body()]);
        return ['successful' => false, 'raw' => $response->json() ?? []];
    }

    return ['successful' => true, 'raw' => $response->json()];
}
    
}