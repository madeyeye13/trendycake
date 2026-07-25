<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inventory_history', function (Blueprint $table) {
            $table->foreign('order_id', 'inv_history_order_fk')->references('id')->on('orders')->nullOnDelete();
        });

        Schema::table('coupon_usages', function (Blueprint $table) {
            $table->foreign('order_id', 'coupon_usage_order_fk')->references('id')->on('orders')->nullOnDelete();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('coupon_id', 'orders_coupon_fk')->references('id')->on('coupons')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('inventory_history', function (Blueprint $table) {
            $table->dropForeign('inv_history_order_fk');
        });

        Schema::table('coupon_usages', function (Blueprint $table) {
            $table->dropForeign('coupon_usage_order_fk');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign('orders_coupon_fk');
        });
    }
};