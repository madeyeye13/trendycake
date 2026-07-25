<?php

namespace App\Enums;

enum ProductType: string
{
    case Simple = 'simple';
    case Configurable = 'configurable';
    case Quote = 'quote';

    public function label(): string
    {
        return match ($this) {
            self::Simple => 'Simple Product',
            self::Configurable => 'Configurable Product',
            self::Quote => 'Quote Product',
        };
    }

    public function ctaLabel(): string
    {
        return match ($this) {
            self::Simple => 'Add to Cart',
            self::Configurable => 'Customize & Add to Cart',
            self::Quote => 'Request Quote',
        };
    }
}