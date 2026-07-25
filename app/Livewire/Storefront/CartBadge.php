<?php

namespace App\Livewire\Storefront;

use App\Services\CartService;
use Livewire\Attributes\On;
use Livewire\Component;

class CartBadge extends Component
{
    public int $count = 0;
    public bool $showDrawer = false;

    public function mount()
    {
        $this->count = app(CartService::class)->itemCount();
    }

    #[On('cart-updated')]
    public function refreshCount()
    {
        $this->count = app(CartService::class)->itemCount();
    }

    public function getCartProperty()
    {
        return app(CartService::class)->getCart();
    }

    public function openDrawer()
    {
        $this->showDrawer = true;
    }

    public function closeDrawer()
    {
        $this->showDrawer = false;
    }

    public function removeItem(int $cartItemId)
    {
        $item = \App\Models\CartItem::findOrFail($cartItemId);
        $name = $item->product->name;

        app(CartService::class)->removeItem($item);
        $this->refreshCount();

        $this->dispatch('toast-now', type: 'success', message: "{$name} removed from cart.");
    }

    public function updateQuantity(int $cartItemId, int $quantity)
    {
        $item = \App\Models\CartItem::findOrFail($cartItemId);
        app(CartService::class)->updateQuantity($item, $quantity);
        $this->refreshCount();
    }

    public function render()
    {
        return view('livewire.storefront.cart-badge');
    }
}