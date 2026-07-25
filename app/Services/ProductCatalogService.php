<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;

class ProductCatalogService
{
    public function getFiltered(
        ?string $search,
        array $categoryIds,
        ?float $minPrice,
        ?float $maxPrice,
        string $sort,
        int $perPage = 12
    ) {
        $query = Product::published()->with('categories');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        if (! empty($categoryIds)) {
            $query->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $categoryIds));
        }

        if ($minPrice !== null) {
            $query->where('base_price', '>=', $minPrice);
        }

        if ($maxPrice !== null) {
            $query->where('base_price', '<=', $maxPrice);
        }

        match ($sort) {
            'price_asc' => $query->orderBy('base_price', 'asc'),
            'price_desc' => $query->orderBy('base_price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->latest(),
        };

        return $query->paginate($perPage)->withQueryString();
    }

    /** Categories with a live count of published products in each, for the filter sidebar */
    public function getCategoriesWithCounts()
    {
        return Category::active()
            ->topLevel()
            ->withCount(['products' => fn ($q) => $q->published()])
            ->orderBy('sort_order')
            ->get();
    }

    public function priceRange(): array
    {
        $min = Product::published()->min('base_price') ?? 0;
        $max = Product::published()->max('base_price') ?? 100000;

        return ['min' => (float) $min, 'max' => (float) $max];
    }
}