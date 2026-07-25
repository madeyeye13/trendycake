<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('tax.vat_enabled', false);
        $this->migrator->add('tax.vat_percentage', 7.5);
    }

    public function down(): void
    {
        $this->migrator->deleteIfExists('tax.vat_enabled');
        $this->migrator->deleteIfExists('tax.vat_percentage');
    }
};