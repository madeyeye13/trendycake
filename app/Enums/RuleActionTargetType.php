<?php

namespace App\Enums;

enum RuleActionTargetType: string
{
    case OptionValue = 'option_value';
    case OptionGroup = 'option_group';

    public function label(): string
    {
        return match ($this) {
            self::OptionValue => 'Option Value',
            self::OptionGroup => 'Option Group',
        };
    }
}