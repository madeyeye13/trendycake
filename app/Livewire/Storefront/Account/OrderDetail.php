<?php

namespace App\Livewire\Storefront\Account;

use App\Models\Order;
use App\Services\OrderCancellationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class OrderDetail extends Component
{
    public Order $order;
    public bool $showCancelModal = false;

    public function mount(string $orderNumber)
    {
        $this->order = Order::where('order_number', $orderNumber)
            ->where('customer_id', Auth::id())
            ->with('items')
            ->firstOrFail();
    }

    public function confirmCancel()
    {
        $this->showCancelModal = true;
    }

    public function cancelOrder()
    {
        $result = app(OrderCancellationService::class)->cancel($this->order);

        $this->showCancelModal = false;

        if ($result['success']) {
            $this->order->refresh();
            $this->dispatch('toast-now', type: 'success', message: $result['message']);
        } else {
            $this->dispatch('toast-now', type: 'error', message: $result['message']);
        }
    }

    public function render()
{
    return view('livewire.storefront.account.order-detail')
        ->layout('components.layouts.account', ['title' => "Order {$this->order->order_number}"]);
}
}