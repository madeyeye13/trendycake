<?php

namespace App\Services;

use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductService
{
    public function getList(?string $search, ?int $categoryId, ?string $productType, string $statusFilter, bool $trashed)
    {
        $query = $trashed ? Product::onlyTrashed() : Product::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($categoryId) {
            $query->whereHas('categories', fn ($q) => $q->where('categories.id', $categoryId));
        }

        if ($productType) {
            $query->where('product_type', $productType);
        }

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        return $query->with('categories')->orderByDesc('created_at')->paginate(15);
    }

    public function create(array $data, array $categoryIds, ?int $primaryCategoryId): Product
    {
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: Str::slug($data['name']));

        $product = Product::create($data);

        $this->syncCategories($product, $categoryIds, $primaryCategoryId);

        return $product;
    }

    public function update(Product $product, array $data, array $categoryIds, ?int $primaryCategoryId): Product
    {
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: Str::slug($data['name']), $product->id);

        $product->update($data);

        $this->syncCategories($product, $categoryIds, $primaryCategoryId);

        return $product;
    }

    protected function syncCategories(Product $product, array $categoryIds, ?int $primaryCategoryId): void
    {
        $syncData = [];

        foreach ($categoryIds as $categoryId) {
            $syncData[$categoryId] = ['is_primary' => $categoryId === $primaryCategoryId];
        }

        $product->categories()->sync($syncData);
    }

    protected function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $original = $slug;
        $i = 1;

        while (
            Product::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$original}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }

    public function bulkDelete(array $ids): int
    {
        return Product::whereIn('id', $ids)->delete();
    }

    public function restore(int $id): Product
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();

        return $product;
    }

    public function forceDelete(int $id): void
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->clearMediaCollection('featured');
        $product->clearMediaCollection('gallery');
        $product->forceDelete();
    }

    public function setFeaturedImage(Product $product, $file): void
    {
        $product->clearMediaCollection('featured');
        $product->addMedia($file->getRealPath())->usingFileName($file->getClientOriginalName())->toMediaCollection('featured');
    }

    public function addGalleryImage(Product $product, $file): void
    {
        $product->addMedia($file->getRealPath())->usingFileName($file->getClientOriginalName())->toMediaCollection('gallery');
    }

    public function removeGalleryImage(int $mediaId): void
    {
        $media = \Spatie\MediaLibrary\MediaCollections\Models\Media::findOrFail($mediaId);
        $media->delete();
    }

    public function reorderGalleryImage(Product $product, int $mediaId, string $direction): void
    {
        $items = $product->getMedia('gallery')->sortBy('order_column')->values();
        $index = $items->search(fn ($m) => $m->id === $mediaId);

        $swapIndex = $direction === 'up' ? $index - 1 : $index + 1;

        if ($swapIndex < 0 || $swapIndex >= $items->count()) {
            return;
        }

        $a = $items[$index];
        $b = $items[$swapIndex];

        $tmp = $a->order_column;
        $a->update(['order_column' => $b->order_column]);
        $b->update(['order_column' => $tmp]);
    }
}