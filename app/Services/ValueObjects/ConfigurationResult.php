<?php

namespace App\Services\ValueObjects;

class ConfigurationResult
{
    /**
     * @param array $resolvedSelections [option_group_id => option_value_id]
     * @param array $corrections list of human-readable correction messages
     * @param array $lineItems [['label' => string, 'price' => float, 'option_value_id' => int]]
     */
    public function __construct(
        public readonly array $resolvedSelections,
        public readonly array $corrections,
        public readonly bool $isValid,
        public readonly array $lineItems,
        public readonly float $totalPrice,
    ) {}

    public function hasCorrections(): bool
    {
        return count($this->corrections) > 0;
    }
}