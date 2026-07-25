<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('currency.default_currency_code', 'NGN');
        $this->migrator->add('currency.auto_detect_by_ip', true);
        $this->migrator->add('currency.allow_manual_switch', true);
    }

    public function down(): void
    {
        $this->migrator->deleteIfExists('currency.default_currency_code');
        $this->migrator->deleteIfExists('currency.auto_detect_by_ip');
        $this->migrator->deleteIfExists('currency.allow_manual_switch');
    }
};