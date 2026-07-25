<?php

namespace App\Services;

use App\Models\OptionGroup;
use App\Models\OptionValue;
use Illuminate\Support\Str;

class OptionValueService
{
    public function getForGroup(OptionGroup $group)
    {
        return $group->values()->orderBy('sort_order')->get();
    }

    public function create(OptionGroup $group, array $data, $swatch = null): OptionValue
    {
        $data['option_group_id'] = $group->id;
        $data['slug'] = $this->uniqueSlug($group, $data['slug'] ?: Str::slug($data['name']));
        $data['sort_order'] = OptionValue::where('option_group_id', $group->id)->max('sort_order') + 1;

        $value = OptionValue::create($data);

        if ($swatch) {
            $value->addMedia($swatch->getRealPath())->usingFileName($swatch->getClientOriginalName())->toMediaCollection('swatch');
        }

        return $value;
    }

    public function update(OptionValue $value, array $data, $swatch = null, bool $removeSwatch = false): OptionValue
    {
        $data['slug'] = $this->uniqueSlug($value->optionGroup, $data['slug'] ?: Str::slug($data['name']), $value->id);

        $value->update($data);

        if ($swatch) {
            $value->clearMediaCollection('swatch');
            $value->addMedia($swatch->getRealPath())->usingFileName($swatch->getClientOriginalName())->toMediaCollection('swatch');
        } elseif ($removeSwatch) {
            $value->clearMediaCollection('swatch');
        }

        return $value;
    }

    protected function uniqueSlug(OptionGroup $group, string $slug, ?int $ignoreId = null): string
    {
        $original = $slug;
        $i = 1;

        while (
            OptionValue::withTrashed()
                ->where('option_group_id', $group->id)
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$original}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function delete(OptionValue $value): void
    {
        $value->delete();
    }

    public function moveUp(OptionValue $value): void
    {
        $sibling = OptionValue::where('option_group_id', $value->option_group_id)
            ->where('sort_order', '<', $value->sort_order)
            ->orderByDesc('sort_order')->first();
        $this->swap($value, $sibling);
    }

    public function moveDown(OptionValue $value): void
    {
        $sibling = OptionValue::where('option_group_id', $value->option_group_id)
            ->where('sort_order', '>', $value->sort_order)
            ->orderBy('sort_order')->first();
        $this->swap($value, $sibling);
    }

    protected function swap(OptionValue $a, ?OptionValue $b): void
    {
        if (! $b) return;

        $tmp = $a->sort_order;
        $a->update(['sort_order' => $b->sort_order]);
        $b->update(['sort_order' => $tmp]);
    }
}