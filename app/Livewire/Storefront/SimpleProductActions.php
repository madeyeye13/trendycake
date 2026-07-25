<?php

namespace App\Livewire\Storefront;

use App\Models\Product;
use App\Services\CartService;
use Livewire\Component;

class SimpleProductActions extends Component
{
    public Product $product;
    public int $quantity = 1;

    public function mount(Product $product)
    {
        $this->product = $product;
    }

    public function addToCart()
    {
        app(CartService::class)->addSimpleProduct($this->product, $this->quantity);
        $this->dispatch('toast-now', type: 'success', message: "{$this->product->name} added to cart.");
        $this->dispatch('cart-updated');
    }

    public function buyNow()
    {
        app(CartService::class)->addSimpleProduct($this->product, $this->quantity);
        $this->dispatch('cart-updated');

        return $this->redirect(url('/cart'), navigate: true);
    }

    public function render()
    {
        return view('livewire.storefront.simple-product-actions');
    }
}