<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class CurrencySettings extends Settings
{
    public string $default_currency_code; // e.g. NGN
    public bool $auto_detect_by_ip;
    public bool $allow_manual_switch;

    public static function group(): string
    {
        return 'currency';
    }
}