<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class TaxSettings extends Settings
{
    public bool $vat_enabled;
    public float $vat_percentage;

    public static function group(): string
    {
        return 'tax';
    }
}