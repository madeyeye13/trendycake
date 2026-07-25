<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('seo.default_meta_title', 'Trendy Cake Affairs | Custom Cakes & Confectionery in Lagos');
        $this->migrator->add('seo.default_meta_description', 'Order custom birthday cakes, wedding cakes, cupcakes and confectionery in Lagos. Trendy Cake Affairs delivers beautifully crafted cakes for every occasion.');
        $this->migrator->add('seo.default_og_image', '');
        $this->migrator->add('seo.twitter_handle', '');
        $this->migrator->add('seo.default_keywords', ['custom cakes lagos', 'wedding cake lagos', 'birthday cake ikeja', 'confectionery lagos']);
    }

    public function down(): void
    {
        $this->migrator->deleteIfExists('seo.default_meta_title');
        $this->migrator->deleteIfExists('seo.default_meta_description');
        $this->migrator->deleteIfExists('seo.default_og_image');
        $this->migrator->deleteIfExists('seo.twitter_handle');
        $this->migrator->deleteIfExists('seo.default_keywords');
    }
};