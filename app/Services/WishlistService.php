<?php

namespace App\Services;

use App\Models\Product;
use App\Models\WishlistItem;
use Illuminate\Support\Facades\Request as RequestFacade;

class WishlistService
{
    protected function token(): string
    {
        return RequestFacade::cookie('guest_token');
    }

    public function getItems()
    {
        return WishlistItem::where('token', $this->token())->with('product')->get();
    }

    public function has(Product $product): bool
    {
        return WishlistItem::where('token', $this->token())
            ->where('product_id', $product->id)
            ->exists();
    }

    public function toggle(Product $product): bool
    {
        $existing = WishlistItem::where('token', $this->token())
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return false; // now removed
        }

        WishlistItem::create(['token' => $this->token(), 'product_id' => $product->id]);
        return true; // now added
    }

    public function count(): int
    {
        return WishlistItem::where('token', $this->token())->count();
    }
}