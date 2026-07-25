<?php

namespace App\Services;

use App\Models\ShippingZone;

class ShippingZoneService
{
    public function getGroupedByState()
    {
        return ShippingZone::orderBy('state')->orderBy('city')->get()->groupBy('state');
    }

    public function updateFee(int $id, float $fee): void
    {
        ShippingZone::findOrFail($id)->update(['base_fee' => $fee]);
    }

    public function toggleActive(int $id): void
    {
        $zone = ShippingZone::findOrFail($id);
        $zone->update(['is_active' => ! $zone->is_active]);
    }

    public function addCity(string $state, string $city, float $fee): ShippingZone
    {
        return ShippingZone::updateOrCreate(
            ['state' => $state, 'city' => $city],
            ['base_fee' => $fee, 'is_active' => true]
        );
    }

    public function addState(string $state, float $fallbackFee): ShippingZone
    {
        return ShippingZone::updateOrCreate(
            ['state' => $state, 'city' => null],
            ['base_fee' => $fallbackFee, 'is_active' => true]
        );
    }

    public function deleteZone(int $id): void
    {
        ShippingZone::findOrFail($id)->delete();
    }
}