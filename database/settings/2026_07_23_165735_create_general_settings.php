<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.site_name', 'Trendy Cake Affairs');
        $this->migrator->add('general.tagline', 'Custom Cakes & Confectionery in Lagos');
        $this->migrator->add('general.logo_path', '');
        $this->migrator->add('general.favicon_path', '');
        $this->migrator->add('general.office_address', 'local government, 8 Majekodunmi St, off Allen Avenue, Allen, Ikeja 100271, Lagos');
        $this->migrator->add('general.phone', '0806 413 9290');
        $this->migrator->add('general.whatsapp_number', '0806 413 9290');
        $this->migrator->add('general.email', '');
        $this->migrator->add('general.business_hours', [
            'monday'    => ['open' => '09:00', 'close' => '18:00', 'closed' => false],
            'tuesday'   => ['open' => '09:00', 'close' => '18:00', 'closed' => false],
            'wednesday' => ['open' => '09:00', 'close' => '18:00', 'closed' => false],
            'thursday'  => ['open' => '09:00', 'close' => '18:00', 'closed' => false],
            'friday'    => ['open' => '09:00', 'close' => '18:00', 'closed' => false],
            'saturday'  => ['open' => '09:00', 'close' => '18:00', 'closed' => false],
            'sunday'    => ['open' => null, 'close' => null, 'closed' => true],
        ]);
        $this->migrator->add('general.instagram_url', '');
        $this->migrator->add('general.facebook_url', '');
        $this->migrator->add('general.tiktok_url', '');
        $this->migrator->add('general.twitter_url', '');
    }

    public function down(): void
    {
        $this->migrator->deleteIfExists('general.site_name');
        $this->migrator->deleteIfExists('general.tagline');
        $this->migrator->deleteIfExists('general.logo_path');
        $this->migrator->deleteIfExists('general.favicon_path');
        $this->migrator->deleteIfExists('general.office_address');
        $this->migrator->deleteIfExists('general.phone');
        $this->migrator->deleteIfExists('general.whatsapp_number');
        $this->migrator->deleteIfExists('general.email');
        $this->migrator->deleteIfExists('general.business_hours');
        $this->migrator->deleteIfExists('general.instagram_url');
        $this->migrator->deleteIfExists('general.facebook_url');
        $this->migrator->deleteIfExists('general.tiktok_url');
        $this->migrator->deleteIfExists('general.twitter_url');
    }
};