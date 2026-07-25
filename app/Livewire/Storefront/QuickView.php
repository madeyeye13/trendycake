<?php

namespace App\Livewire\Storefront;

use App\Models\Product;
use App\Services\CartService;
use App\Services\WishlistService;
use Livewire\Attributes\On;
use Livewire\Component;

class QuickView extends Component
{
    public ?Product $product = null;
    public bool $show = false;
    public int $quantity = 1;
    public bool $isWishlisted = false;
    public ?string $activeImageUrl = null;

    #[On('open-quick-view')]
    public function open($productId)
    {
        $this->product = Product::with('categories')->findOrFail($productId);
        $this->quantity = 1;
        $this->isWishlisted = app(WishlistService::class)->has($this->product);
        $this->activeImageUrl = $this->product->getFirstMediaUrl('featured', 'medium') ?: null;
        $this->show = true;
    }

    public function close()
    {
        $this->show = false;
        $this->product = null;
    }

    public function setActiveImage(string $url)
    {
        $this->activeImageUrl = $url;
    }

    public function incrementQuantity()
    {
        $this->quantity++;
    }

    public function decrementQuantity()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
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

    public function addToCart()
    {
        app(CartService::class)->addSimpleProduct($this->product, $this->quantity);

        $this->dispatch('toast-now', type: 'success', message: "{$this->product->name} added to cart.");
        $this->dispatch('cart-updated');

        $this->close();
    }

    public function buyNow()
    {
        app(CartService::class)->addSimpleProduct($this->product, $this->quantity);
        $this->dispatch('cart-updated');

        return $this->redirect(url('/cart'), navigate: true);
    }

    public function render()
    {
        return view('livewire.storefront.quick-view');
    }
}