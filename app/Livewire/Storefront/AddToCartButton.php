<?php

namespace App\Livewire\Storefront;

use App\Models\Product;
use App\Services\CartService;
use Livewire\Component;

class AddToCartButton extends Component
{
    public Product $product;

    public function mount(Product $product)
    {
        $this->product = $product;
    }

    public function addSimpleToCart()
    {
        app(CartService::class)->addSimpleProduct($this->product, 1);

        $this->dispatch('toast-now', type: 'success', message: "{$this->product->name} added to cart.");
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        return view('livewire.storefront.add-to-cart-button');
    }
}