<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_option_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_option_group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('option_value_id')->constrained()->cascadeOnDelete();

            $table->string('price_type')->default('no_charge'); // PriceRuleType enum
            $table->decimal('price_amount', 12, 2)->nullable();

            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order_override')->nullable();
            $table->string('sku_override')->nullable();

            $table->timestamp('available_from')->nullable();
            $table->timestamp('available_until')->nullable();

            $table->json('meta')->nullable();

            $table->timestamps();

            $table->unique(['product_option_group_id', 'option_value_id'], 'pov_group_value_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_option_values');
    }
};