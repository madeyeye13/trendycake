<?php

namespace App\Livewire\Storefront;

use App\Models\Product;
use App\Services\ProductReviewService;
use App\Services\WishlistService;
use Livewire\Component;

class ProductDetail extends Component
{
    public Product $product;
    public ?string $activeImageUrl = null;
    public bool $isWishlisted = false;

    public function mount(string $slug)
    {
        $this->product = Product::published()
            ->where('slug', $slug)
            ->with('categories', 'optionGroups.optionGroup', 'optionGroups.optionValues.optionValue')
            ->firstOrFail();

        $this->activeImageUrl = $this->product->getFirstMediaUrl('featured', 'medium') ?: null;
        $this->isWishlisted = app(WishlistService::class)->has($this->product);
    }

    public function setActiveImage(string $url)
    {
        $this->activeImageUrl = $url;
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

    public function getReviewsProperty()
    {
        return app(ProductReviewService::class)->getApproved($this->product);
    }

    public function getRelatedProductsProperty()
    {
        $categoryIds = $this->product->categories->pluck('id');

        if ($categoryIds->isEmpty()) {
            return collect();
        }

        return Product::published()
            ->where('id', '!=', $this->product->id)
            ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $categoryIds))
            ->limit(4)
            ->get();
    }

    public function render()
    {
        $schema = '<script type="application/ld+json">' . json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $this->product->name,
            'description' => $this->product->short_description ?? $this->product->meta_description,
            'image' => $this->activeImageUrl,
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => 'NGN',
                'price' => (string) $this->product->base_price,
                'availability' => 'https://schema.org/InStock',
            ],
            'aggregateRating' => $this->product->reviewCount() > 0 ? [
                '@type' => 'AggregateRating',
                'ratingValue' => (string) $this->product->averageRating(),
                'reviewCount' => (string) $this->product->reviewCount(),
            ] : null,
        ], JSON_UNESCAPED_SLASHES) . '</script>';

        return view('livewire.storefront.product-detail')->layout('components.layouts.app', [
            'title' => $this->product->meta_title ?: $this->product->name,
            'description' => $this->product->meta_description ?: $this->product->short_description,
            'schema' => $schema,
        ]);
    }
}