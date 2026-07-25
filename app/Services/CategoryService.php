<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CategoryService
{
    /**
     * Returns categories for the list view. If searching, returns a flat
     * filtered match list. Otherwise returns the full hierarchy flattened
     * with a `depth` property for visual indentation.
     */
    public function getList(?string $search, string $statusFilter, bool $trashed)
    {
        $query = $trashed ? Category::onlyTrashed() : Category::query();

        if ($statusFilter === 'active') {
            $query->where('is_active', true);
        } elseif ($statusFilter === 'inactive') {
            $query->where('is_active', false);
        }

        if ($search) {
            return $query->where('name', 'like', "%{$search}%")
                ->orderBy('name')
                ->get()
                ->map(function ($category) {
                    $category->depth = 0;
                    return $category;
                });
        }

        $all = $query->orderBy('sort_order')->get();

        return $this->flattenTree($all);
    }

    protected function flattenTree($all, $parentId = null, $depth = 0)
    {
        $result = collect();

        $children = $all->where('parent_id', $parentId)->sortBy('sort_order');

        foreach ($children as $child) {
            $child->depth = $depth;
            $result->push($child);
            $result = $result->merge($this->flattenTree($all, $child->id, $depth + 1));
        }

        return $result;
    }

    /** Options for the parent-category picker, excluding a category and its own descendants */
    public function parentOptions(?int $excludeCategoryId = null)
    {
        $all = Category::orderBy('sort_order')->get();

        $excludeIds = [];
        if ($excludeCategoryId) {
            $excludeIds = array_merge([$excludeCategoryId], $this->getDescendantIds($all, $excludeCategoryId));
        }

        return $this->flattenTree($all)->reject(fn ($c) => in_array($c->id, $excludeIds))->values();
    }

    protected function getDescendantIds($all, int $categoryId): array
    {
        $ids = [];
        $children = $all->where('parent_id', $categoryId);

        foreach ($children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $this->getDescendantIds($all, $child->id));
        }

        return $ids;
    }

    public function create(array $data, $photo = null): Category
    {
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: Str::slug($data['name']));

        $category = Category::create($data);

        if ($photo) {
            $category->addMedia($photo->getRealPath())->usingFileName($photo->getClientOriginalName())->toMediaCollection('image');
        }

        return $category;
    }

    public function update(Category $category, array $data, $photo = null, bool $removePhoto = false): Category
    {
        if (! empty($data['parent_id'])) {
            $this->guardAgainstCircularReference($category, (int) $data['parent_id']);
        }

        $data['slug'] = $this->uniqueSlug($data['slug'] ?: Str::slug($data['name']), $category->id);

        $category->update($data);

        if ($photo) {
            $category->clearMediaCollection('image');
            $category->addMedia($photo->getRealPath())->usingFileName($photo->getClientOriginalName())->toMediaCollection('image');
        } elseif ($removePhoto) {
            $category->clearMediaCollection('image');
        }

        return $category;
    }

    protected function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $original = $slug;
        $i = 1;

        while (
            Category::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$original}-{$i}";
            $i++;
        }

        return $slug;
    }

    protected function guardAgainstCircularReference(Category $category, int $parentId): void
    {
        if ($parentId === $category->id) {
            throw ValidationException::withMessages(['parent_id' => 'A category cannot be its own parent.']);
        }

        $all = Category::all();
        $descendantIds = $this->getDescendantIds($all, $category->id);

        if (in_array($parentId, $descendantIds)) {
            throw ValidationException::withMessages(['parent_id' => 'A category cannot be moved under one of its own subcategories.']);
        }
    }

    /** @return array{childrenCount: int} */
    public function delete(Category $category): array
    {
        $childrenCount = Category::where('parent_id', $category->id)->count();
        $category->delete();

        return ['childrenCount' => $childrenCount];
    }

    public function bulkDelete(array $ids): int
    {
        return Category::whereIn('id', $ids)->delete();
    }

    public function restore(int $id): Category
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();

        return $category;
    }

    public function forceDelete(int $id): void
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->clearMediaCollection('image');
        $category->forceDelete();
    }

    public function moveUp(Category $category): void
    {
        $sibling = Category::where('parent_id', $category->parent_id)
            ->where('sort_order', '<', $category->sort_order)
            ->orderByDesc('sort_order')
            ->first();

        $this->swapOrder($category, $sibling);
    }

    public function moveDown(Category $category): void
    {
        $sibling = Category::where('parent_id', $category->parent_id)
            ->where('sort_order', '>', $category->sort_order)
            ->orderBy('sort_order')
            ->first();

        $this->swapOrder($category, $sibling);
    }

    protected function swapOrder(Category $a, ?Category $b): void
    {
        if (! $b) {
            return;
        }

        DB::transaction(function () use ($a, $b) {
            $tmp = $a->sort_order;
            $a->update(['sort_order' => $b->sort_order]);
            $b->update(['sort_order' => $tmp]);
        });
    }
}