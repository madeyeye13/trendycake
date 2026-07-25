<?php

namespace App\Enums;

enum PriceRuleType: string
{
    case Fixed = 'fixed';
    case PercentageIncrease = 'percentage_increase';
    case PercentageDiscount = 'percentage_discount';
    case Multiply = 'multiply';
    case Override = 'override';
    case NoCharge = 'no_charge';

    public function label(): string
    {
        return match ($this) {
            self::Fixed => 'Fixed Amount',
            self::PercentageIncrease => 'Percentage Increase',
            self::PercentageDiscount => 'Percentage Discount',
            self::Multiply => 'Multiply',
            self::Override => 'Override Base Price',
            self::NoCharge => 'No Charge',
        };
    }
}