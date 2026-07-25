<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('payment.paystack_enabled', true);
        $this->migrator->add('payment.flutterwave_enabled', false);
        $this->migrator->add('payment.active_mode', 'test');
        $this->migrator->add('payment.paystack_public_key', '');
        $this->migrator->add('payment.flutterwave_public_key', '');
    }

    public function down(): void
    {
        $this->migrator->deleteIfExists('payment.paystack_enabled');
        $this->migrator->deleteIfExists('payment.flutterwave_enabled');
        $this->migrator->deleteIfExists('payment.active_mode');
        $this->migrator->deleteIfExists('payment.paystack_public_key');
        $this->migrator->deleteIfExists('payment.flutterwave_public_key');
    }
};