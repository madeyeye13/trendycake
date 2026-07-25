<?php

namespace App\Enums;

enum OptionDisplayType: string
{
    case Radio = 'radio';
    case Dropdown = 'dropdown';
    case Checkbox = 'checkbox';
    case MultiSelect = 'multi_select';
    case Text = 'text';
    case Textarea = 'textarea';
    case Number = 'number';
    case Date = 'date';
    case Time = 'time';
    case Color = 'color';
    case Image = 'image';
    case File = 'file';

    public function label(): string
    {
        return str($this->value)->replace('_', ' ')->title();
    }

    /** Types that store a value_id (or ids) from option_values table */
    public function usesPredefinedValues(): bool
    {
        return in_array($this, [self::Radio, self::Dropdown, self::Checkbox, self::MultiSelect, self::Color]);
    }

    /** Types that allow multiple selections at once */
    public function isMultiple(): bool
    {
        return in_array($this, [self::Checkbox, self::MultiSelect]);
    }

    /** Types where the customer provides free-form input rather than picking from a list */
    public function isFreeform(): bool
    {
        return in_array($this, [self::Text, self::Textarea, self::Number, self::Date, self::Time, self::Image, self::File]);
    }
}