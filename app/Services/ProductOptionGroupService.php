<?php

namespace App\Services;

use App\Enums\PriceRuleType;
use App\Models\OptionGroup;
use App\Models\Product;
use App\Models\ProductOptionGroup;
use App\Models\ProductOptionValue;

class ProductOptionGroupService
{
    public function getAttached(Product $product)
    {
        return $product->optionGroups()
            ->with(['optionGroup', 'optionValues.optionValue'])
            ->get()
            ->sortBy(fn ($pog) => $pog->optionGroup->sort_order);
    }

    public function getAvailableToAttach(Product $product)
    {
        $attachedGroupIds = $product->optionGroups()->pluck('option_group_id');

        return OptionGroup::active()
            ->whereNotIn('id', $attachedGroupIds)
            ->orderBy('sort_order')
            ->get();
    }

    public function attach(Product $product, int $optionGroupId): ProductOptionGroup
    {
        $productOptionGroup = ProductOptionGroup::create([
            'product_id' => $product->id,
            'option_group_id' => $optionGroupId,
            'is_active' => true,
        ]);

        $this->syncNewValues($productOptionGroup);

        return $productOptionGroup;
    }

    public function detach(ProductOptionGroup $productOptionGroup): void
    {
        $productOptionGroup->optionValues()->delete();
        $productOptionGroup->delete();
    }

    public function updateOverrides(ProductOptionGroup $productOptionGroup, array $data): void
    {
        $productOptionGroup->update($data);
    }

    /**
     * Creates a ProductOptionValue row (defaulted to no_charge) for every
     * OptionValue in this group that doesn't already have one — covers both
     * the initial attach and values added to the group after attachment.
     */
    public function syncNewValues(ProductOptionGroup $productOptionGroup): int
    {
        $existingOptionValueIds = $productOptionGroup->optionValues()->pluck('option_value_id')->all();

        $missingValues = $productOptionGroup->optionGroup->values()
            ->active()
            ->whereNotIn('id', $existingOptionValueIds)
            ->get();

        $isFirst = $productOptionGroup->optionValues()->count() === 0;

        foreach ($missingValues as $index => $optionValue) {
            ProductOptionValue::create([
                'product_option_group_id' => $productOptionGroup->id,
                'option_value_id' => $optionValue->id,
                'price_type' => PriceRuleType::NoCharge->value,
                'price_amount' => null,
                'is_default' => $isFirst && $index === 0,
                'is_active' => true,
            ]);
        }

        return $missingValues->count();
    }

    public function updateValuePricing(ProductOptionValue $productOptionValue, array $data): void
    {
        // If this value is being set as default, unset default on siblings within the same group
        if (! empty($data['is_default'])) {
            ProductOptionValue::where('product_option_group_id', $productOptionValue->product_option_group_id)
                ->where('id', '!=', $productOptionValue->id)
                ->update(['is_default' => false]);
        }

        $productOptionValue->update($data);
    }
}