<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weight_surcharge_tiers', function (Blueprint $table) {
            $table->id();
            $table->decimal('min_weight_kg', 8, 3);
            $table->decimal('max_weight_kg', 8, 3)->nullable(); // null = no upper bound (this is the top tier)
            $table->decimal('surcharge', 10, 2);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weight_surcharge_tiers');
    }
};