<?php

namespace App\Livewire\Storefront;

use App\Models\Product;
use App\Services\WishlistService;
use Livewire\Component;

class ProductCardActions extends Component
{
    public Product $product;
    public bool $isWishlisted = false;

    public function mount(Product $product)
    {
        $this->product = $product;
        $this->isWishlisted = app(WishlistService::class)->has($product);
    }

    public function toggleWishlist()
    {
        $nowWishlisted = app(WishlistService::class)->toggle($this->product);
        $this->isWishlisted = $nowWishlisted;

        $this->dispatch('toast-now', type: 'success', message: $nowWishlisted
            ? "{$this->product->name} added to wishlist."
            : "{$this->product->name} removed from wishlist.");

        $this->dispatch('wishlist-updated');
    }

    public function render()
    {
        return view('livewire.storefront.product-card-actions');
    }
}