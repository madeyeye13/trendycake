<?php

namespace App\Enums;

enum RuleActionType: string
{
    case Enable = 'enable';
    case Disable = 'disable';
    case Require = 'require';
    case SetPriceType = 'set_price_type';
    case SetPriceAmount = 'set_price_amount';
    case SetMinSelections = 'set_min_selections';
    case SetMaxSelections = 'set_max_selections';
    case SetPrice = 'set_price';

    public function label(): string
    {
        return match ($this) {
            self::Enable => 'Enable',
            self::Disable => 'Disable',
            self::Require => 'Require',
            self::SetPrice => 'Set Price',
            self::SetPriceType => 'Set Price Type (advanced)',
            self::SetPriceAmount => 'Set Price Amount (advanced)',
            self::SetMinSelections => 'Set Min Selections',
            self::SetMaxSelections => 'Set Max Selections',
        };
    }

    /** Actions that affect pricing rather than visibility/validation */
    public function isPricingAction(): bool
    {
        return in_array($this, [self::SetPriceType, self::SetPriceAmount]);
    }

    /** Actions that affect validation constraints rather than pricing/visibility */
    public function isValidationAction(): bool
    {
        return in_array($this, [self::SetMinSelections, self::SetMaxSelections]);
    }
}