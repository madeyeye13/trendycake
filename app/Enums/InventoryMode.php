<?php

namespace App\Enums;

enum InventoryMode: string
{
    case Unlimited = 'unlimited';
    case Tracked = 'tracked';

    public function label(): string
    {
        return match ($this) {
            self::Unlimited => 'Unlimited / Made-to-order',
            self::Tracked => 'Track Inventory',
        };
    }
}