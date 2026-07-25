<?php

namespace App\Livewire\Storefront;

use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderFulfillmentService;
use App\Services\Payments\PaymentGatewayFactory;
use Illuminate\Http\Request;
use Livewire\Component;

class CheckoutCallback extends Component
{
    public ?Order $order = null;
    public string $gateway = '';
    public bool $verifying = true;

    public function mount(Request $request, string $gateway)
    {
        $this->gateway = $gateway;

        $reference = $request->query('reference') ?? $request->query('tx_ref');

        if (! $reference) {
            $this->verifying = false;
            return;
        }

        $this->order = Order::where('order_number', $reference)->first();

        if (! $this->order) {
            $this->verifying = false;
            return;
        }

        $this->verifyNow($reference);
    }

    protected function verifyNow(string $reference)
    {
        // Idempotency guard — if already paid (e.g. page refreshed), don't re-process
        if ($this->order->status->value === 'paid') {
            $this->verifying = false;
            return;
        }

        $gatewayService = PaymentGatewayFactory::make($this->gateway);
        $result = $gatewayService->verify($reference);

        if (! $result['successful']) {
            $this->order->update(['status' => 'failed']);
            Payment::where('order_id', $this->order->id)->update(['status' => 'failed', 'gateway_response' => $result['raw']]);
            $this->verifying = false;
            return;
        }

        // Amount integrity check
        if (abs($result['amount'] - (float) $this->order->total) > 1.0) {
            $this->order->update(['status' => 'failed']);
            Payment::where('order_id', $this->order->id)->update(['status' => 'failed', 'gateway_response' => $result['raw']]);
            $this->verifying = false;
            return;
        }

        Payment::where('order_id', $this->order->id)
            ->update(['status' => 'successful', 'gateway_response' => $result['raw'], 'paid_at' => now()]);

        app(OrderFulfillmentService::class)->markAsPaid($this->order);

        $this->order->refresh();
        $this->verifying = false;
    }

    public function render()
    {
        return view('livewire.storefront.checkout-callback')->layout('components.layouts.app', [
            'title' => 'Order Confirmation',
        ]);
    }
}