<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class PaymentSettings extends Settings
{
    public bool $paystack_enabled;
    public bool $flutterwave_enabled;
    public string $active_mode; // 'test' or 'live' — secret keys stay in .env, never here
    public string $paystack_public_key;
    public string $flutterwave_public_key;

    public static function group(): string
    {
        return 'payment';
    }
}