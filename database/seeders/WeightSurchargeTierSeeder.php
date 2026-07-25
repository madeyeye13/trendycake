<?php

namespace Database\Seeders;

use App\Models\WeightSurchargeTier;
use Illuminate\Database\Seeder;

class WeightSurchargeTierSeeder extends Seeder
{
    public function run(): void
    {
        $tiers = [
            ['min_weight_kg' => 0, 'max_weight_kg' => 2, 'surcharge' => 0, 'sort_order' => 1],
            ['min_weight_kg' => 2, 'max_weight_kg' => 5, 'surcharge' => 500, 'sort_order' => 2],
            ['min_weight_kg' => 5, 'max_weight_kg' => 10, 'surcharge' => 1000, 'sort_order' => 3],
            ['min_weight_kg' => 10, 'max_weight_kg' => null, 'surcharge' => 2000, 'sort_order' => 4],
        ];

        foreach ($tiers as $tier) {
            WeightSurchargeTier::updateOrCreate(
                ['min_weight_kg' => $tier['min_weight_kg']],
                $tier
            );
        }
    }
}