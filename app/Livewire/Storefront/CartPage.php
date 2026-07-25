<?php

namespace App\Livewire\Storefront;

use App\Models\CartItem;
use App\Services\CartService;
use Livewire\Component;

class CartPage extends Component
{
    public function getCartProperty()
    {
        return app(CartService::class)->getCart();
    }

    public function updateQuantity(int $cartItemId, int $quantity)
    {
        $item = CartItem::findOrFail($cartItemId);
        app(CartService::class)->updateQuantity($item, $quantity);

        $this->dispatch('cart-updated');
    }

    public function removeItem(int $cartItemId)
    {
        $item = CartItem::findOrFail($cartItemId);
        $name = $item->product->name;

        app(CartService::class)->removeItem($item);

        $this->dispatch('toast-now', type: 'success', message: "{$name} removed from cart.");
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        return view('livewire.storefront.cart-page')
            ->layout('components.layouts.app', [
                'title' => 'Your Cart',
            ]);
    }
}