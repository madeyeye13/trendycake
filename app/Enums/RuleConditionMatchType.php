<?php

namespace App\Enums;

enum RuleConditionMatchType: string
{
    case IsSelected = 'is_selected';
    case IsNotSelected = 'is_not_selected';

    public function label(): string
    {
        return match ($this) {
            self::IsSelected => 'Is Selected',
            self::IsNotSelected => 'Is Not Selected',
        };
    }
}