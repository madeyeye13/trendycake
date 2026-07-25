<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public string $site_name;
    public string $tagline;
    public string $logo_path;
    public string $favicon_path;
    public string $office_address;
    public string $phone;
    public string $whatsapp_number;
    public string $email;
    public array $business_hours; // ['monday' => ['open' => '09:00', 'close' => '18:00', 'closed' => false], ...]

    public string $instagram_url;
    public string $facebook_url;
    public string $tiktok_url;
    public string $twitter_url;
    public string $product_card_style; // 'flat' or 'rounded'

    public int $min_order_lead_days;

    public static function group(): string
    {
        return 'general';
    }
}