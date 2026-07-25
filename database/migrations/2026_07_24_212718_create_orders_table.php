<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->uuid('token')->nullable();
            $table->foreignId('customer_id')->nullable(); // FK added once customers/User linkage is finalized

            // Contact snapshot
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');

            // Address
            $table->string('country');
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('street_address');
            $table->string('postal_code')->nullable();

            $table->date('delivery_date')->nullable();
            $table->text('order_notes')->nullable();

            // Financial breakdown (all NGN, snapshotted)
            $table->decimal('subtotal', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->foreignId('coupon_id')->nullable();
            $table->decimal('shipping_fee', 12, 2)->nullable(); // null = TBD (international / unlisted city)
            $table->decimal('processing_fee', 12, 2)->default(0);
            $table->decimal('vat_amount', 12, 2)->default(0);
            $table->decimal('total', 12, 2);

            // Display currency (for the customer's own reference — actual charge is always NGN)
            $table->string('currency_code', 3)->default('NGN');
            $table->decimal('display_total', 12, 2)->nullable();

            $table->string('status')->default('pending'); // OrderStatus enum
            $table->string('payment_method')->nullable(); // paystack / flutterwave / gift_card
            $table->string('payment_reference')->nullable();

            // Shipment tracking
            $table->string('tracking_number')->nullable();
            $table->string('tracking_url')->nullable();
            $table->string('driver_name')->nullable();
            $table->string('driver_phone')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['customer_email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};