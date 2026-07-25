<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.product_card_style', 'rounded');
    }

    public function down(): void
    {
        $this->migrator->deleteIfExists('general.product_card_style');
    }
};