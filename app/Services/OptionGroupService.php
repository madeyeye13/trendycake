<?php

namespace App\Services;

use App\Models\OptionGroup;
use Illuminate\Support\Str;

class OptionGroupService
{
    public function getList(?string $search, string $statusFilter, bool $trashed)
    {
        $query = $trashed ? OptionGroup::onlyTrashed() : OptionGroup::query();

        if ($statusFilter === 'active') {
            $query->where('is_active', true);
        } elseif ($statusFilter === 'inactive') {
            $query->where('is_active', false);
        }

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        return $query->withCount('values')->orderBy('sort_order')->get();
    }

    public function create(array $data): OptionGroup
    {
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: Str::slug($data['name']));
        $data['sort_order'] = OptionGroup::max('sort_order') + 1;

        return OptionGroup::create($data);
    }

    public function update(OptionGroup $group, array $data): OptionGroup
    {
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: Str::slug($data['name']), $group->id);

        $group->update($data);

        return $group;
    }

    protected function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $original = $slug;
        $i = 1;

        while (
            OptionGroup::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$original}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function delete(OptionGroup $group): int
    {
        $valueCount = $group->values()->count();
        $group->delete();

        return $valueCount;
    }

    public function bulkDelete(array $ids): int
    {
        return OptionGroup::whereIn('id', $ids)->delete();
    }

    public function restore(int $id): OptionGroup
    {
        $group = OptionGroup::onlyTrashed()->findOrFail($id);
        $group->restore();

        return $group;
    }

    public function forceDelete(int $id): void
    {
        $group = OptionGroup::onlyTrashed()->findOrFail($id);
        $group->values()->forceDelete();
        $group->forceDelete();
    }

    public function moveUp(OptionGroup $group): void
    {
        $sibling = OptionGroup::where('sort_order', '<', $group->sort_order)->orderByDesc('sort_order')->first();
        $this->swap($group, $sibling);
    }

    public function moveDown(OptionGroup $group): void
    {
        $sibling = OptionGroup::where('sort_order', '>', $group->sort_order)->orderBy('sort_order')->first();
        $this->swap($group, $sibling);
    }

    protected function swap(OptionGroup $a, ?OptionGroup $b): void
    {
        if (! $b) return;

        $tmp = $a->sort_order;
        $a->update(['sort_order' => $b->sort_order]);
        $b->update(['sort_order' => $tmp]);
    }
}