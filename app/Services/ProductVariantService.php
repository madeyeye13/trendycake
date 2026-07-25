<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;

class ProductVariantService
{
    public function getForProduct(Product $product)
    {
        return $product->variants()
            ->with('optionValues.optionValue.optionGroup')
            ->orderBy('sort_order')
            ->get();
    }

    public function create(Product $product, array $data, array $productOptionValueIds): ProductVariant
    {
        $data['sort_order'] = ProductVariant::where('product_id', $product->id)->max('sort_order') + 1;
        $data['product_id'] = $product->id;

        $variant = ProductVariant::create($data);

        $variant->optionValues()->sync($productOptionValueIds);

        return $variant;
    }

    public function update(ProductVariant $variant, array $data, array $productOptionValueIds): ProductVariant
    {
        $variant->update($data);
        $variant->optionValues()->sync($productOptionValueIds);

        return $variant;
    }

    public function delete(ProductVariant $variant): void
    {
        $variant->clearMediaCollection('gallery');
        $variant->delete();
    }

    public function moveUp(ProductVariant $variant): void
    {
        $sibling = ProductVariant::where('product_id', $variant->product_id)
            ->where('sort_order', '<', $variant->sort_order)
            ->orderByDesc('sort_order')->first();
        $this->swap($variant, $sibling);
    }

    public function moveDown(ProductVariant $variant): void
    {
        $sibling = ProductVariant::where('product_id', $variant->product_id)
            ->where('sort_order', '>', $variant->sort_order)
            ->orderBy('sort_order')->first();
        $this->swap($variant, $sibling);
    }

    protected function swap(ProductVariant $a, ?ProductVariant $b): void
    {
        if (! $b) return;

        $tmp = $a->sort_order;
        $a->update(['sort_order' => $b->sort_order]);
        $b->update(['sort_order' => $tmp]);
    }

    /** Does a variant with this exact combination of option values already exist (excluding a given variant)? */
    public function combinationExists(Product $product, array $productOptionValueIds, ?int $ignoreVariantId = null): bool
    {
        sort($productOptionValueIds);

        foreach ($this->getForProduct($product) as $variant) {
            if ($ignoreVariantId && $variant->id === $ignoreVariantId) {
                continue;
            }

            $existingIds = $variant->optionValues->pluck('id')->sort()->values()->all();

            if ($existingIds === array_values($productOptionValueIds)) {
                return true;
            }
        }

        return false;
    }
}