<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.min_order_lead_days', 2);
    }

    public function down(): void
    {
        $this->migrator->deleteIfExists('general.min_order_lead_days');
    }
};