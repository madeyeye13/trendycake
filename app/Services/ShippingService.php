<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\ShippingZone;
use App\Models\WeightSurchargeTier;

class ShippingService
{
    /**
     * Returns either a numeric fee (NGN) for Nigerian addresses,
     * or null for non-Nigerian addresses — meaning "fee to be confirmed after order."
     */
    public function calculate(Cart $cart, string $country, ?string $state = null, ?string $city = null): ?float
    {
        if (strtolower($country) !== 'nigeria') {
            return null; // international — quoted after order placement
        }

        $baseFee = $this->resolveBaseFee($state, $city);

        if ($baseFee === null) {
            return null; // no fee configured for this city yet — treat like "quoted after order"
        }

        $totalWeight = $this->calculateCartWeight($cart);
        $surcharge = $this->resolveWeightSurcharge($totalWeight);

        return $baseFee + $surcharge;
    }

    protected function resolveBaseFee(?string $state, ?string $city): ?float
{
    if (! $state) {
        return null;
    }

    // Exact city match takes priority
    if ($city) {
        $cityZone = ShippingZone::active()
            ->where('state', $state)
            ->where('city', $city)
            ->first();

        if ($cityZone) {
            return (float) $cityZone->base_fee;
        }
    }

    // Fallback: state-wide row (city = null) — covers any city not individually listed
    $stateZone = ShippingZone::active()
        ->where('state', $state)
        ->whereNull('city')
        ->first();

    return $stateZone ? (float) $stateZone->base_fee : null;
}


    protected function calculateCartWeight(Cart $cart): float
    {
        $totalWeight = 0;

        foreach ($cart->items as $item) {
            $itemWeight = $this->resolveItemWeight($item);
            $totalWeight += $itemWeight * $item->quantity;
        }

        return $totalWeight;
    }

    protected function resolveItemWeight($cartItem): float
    {
        // If the item has selections, check if any selected option value carries its own weight
        if (! empty($cartItem->selections)) {
            foreach ($cartItem->selections as $productOptionValueId) {
                $pov = \App\Models\ProductOptionValue::find($productOptionValueId);
                if ($pov && $pov->weight_kg !== null) {
                    return (float) $pov->weight_kg;
                }
            }
        }

        return (float) ($cartItem->product->default_weight_kg ?? 1.0);
    }

    protected function resolveWeightSurcharge(float $totalWeight): float
    {
        $tier = WeightSurchargeTier::where('min_weight_kg', '<=', $totalWeight)
            ->where(function ($q) use ($totalWeight) {
                $q->whereNull('max_weight_kg')->orWhere('max_weight_kg', '>', $totalWeight);
            })
            ->orderByDesc('min_weight_kg')
            ->first();

        return $tier ? (float) $tier->surcharge : 0;
    }
}