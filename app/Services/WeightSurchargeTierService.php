<?php

namespace App\Services;

use App\Models\WeightSurchargeTier;

class WeightSurchargeTierService
{
    public function getAll()
    {
        return WeightSurchargeTier::orderBy('sort_order')->get();
    }

    public function create(array $data): WeightSurchargeTier
    {
        $data['sort_order'] = WeightSurchargeTier::max('sort_order') + 1;

        return WeightSurchargeTier::create($data);
    }

    public function update(WeightSurchargeTier $tier, array $data): WeightSurchargeTier
    {
        $tier->update($data);

        return $tier;
    }

    public function delete(WeightSurchargeTier $tier): void
    {
        $tier->delete();
    }
}