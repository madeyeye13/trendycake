<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class SeoSettings extends Settings
{
    public string $default_meta_title;
    public string $default_meta_description;
    public string $default_og_image;
    public string $twitter_handle;
    public array $default_keywords;

    public static function group(): string
    {
        return 'seo';
    }
}