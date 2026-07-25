<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Request as RequestFacade;

class CartService
{
    public function getOrCreateCart(): Cart
    {
        $token = RequestFacade::cookie('guest_token');

        return Cart::firstOrCreate(['token' => $token]);
    }

    public function getCart(): ?Cart
    {
        $token = RequestFacade::cookie('guest_token');

        return Cart::where('token', $token)->with('items.product', 'items.variant')->first();
    }

    /**
     * Add a Simple product to the cart. No configuration, just quantity.
     */
    public function addSimpleProduct(Product $product, int $quantity = 1): CartItem
    {
        $cart = $this->getOrCreateCart();

        // If this exact simple product is already in the cart, just bump quantity
        $existing = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->whereNull('product_variant_id')
            ->whereNull('selections')
            ->first();

        $unitPrice = (float) $product->base_price;

        if ($existing) {
            $existing->update([
                'quantity' => $existing->quantity + $quantity,
                'line_total_snapshot' => $unitPrice * ($existing->quantity + $quantity),
            ]);

            return $existing;
        }

        return CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => $quantity,
            'unit_price_snapshot' => $unitPrice,
            'line_total_snapshot' => $unitPrice * $quantity,
        ]);
    }

    /**
     * Add a Configurable product — takes the resolved output of PricingService::evaluate()
     * plus any free-text values and uploaded file paths from non-selection option groups.
     */
    public function addConfigurableProduct(
        Product $product,
        array $resolvedSelections,
        array $selectionsDisplay,
        float $unitPrice,
        int $quantity = 1,
        array $freeTextValues = [],
        array $uploadedFiles = [],
        ?int $productVariantId = null
    ): CartItem {
        $cart = $this->getOrCreateCart();

        return CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'product_variant_id' => $productVariantId,
            'quantity' => $quantity,
            'selections' => $resolvedSelections,
            'free_text_values' => $freeTextValues ?: null,
            'uploaded_files' => $uploadedFiles ?: null,
            'selections_display' => $selectionsDisplay,
            'unit_price_snapshot' => $unitPrice,
            'line_total_snapshot' => $unitPrice * $quantity,
        ]);
    }

    public function updateQuantity(CartItem $item, int $quantity): void
    {
        if ($quantity < 1) {
            $this->removeItem($item);
            return;
        }

        $item->update([
            'quantity' => $quantity,
            'line_total_snapshot' => (float) $item->unit_price_snapshot * $quantity,
        ]);
    }

    public function getItem(int $cartItemId): ?\App\Models\CartItem
    {
        $cart = $this->getCart();

        if (! $cart) {
            return null;
        }

        return $cart->items()->where('id', $cartItemId)->first();
    }

    public function removeItem(CartItem $item): void
    {
        $item->delete();
    }

    public function clearCart(): void
    {
        $this->getOrCreateCart()->items()->delete();
    }

    public function itemCount(): int
    {
        return $this->getCart()?->itemCount() ?? 0;
    }

    public function subtotal(): float
    {
        return $this->getCart()?->total() ?? 0;
    }
}