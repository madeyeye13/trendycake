<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();

            $table->enum('layout_type', ['standard', 'overlay'])->default('standard');
            $table->unsignedTinyInteger('overlay_opacity')->default(50); // 0-100, only relevant when layout_type = overlay
            $table->enum('text_color', ['light', 'dark'])->default('dark');

            $table->string('primary_cta_label')->nullable();
            $table->string('primary_cta_url')->nullable();
            $table->boolean('primary_cta_new_tab')->default(false); // needed for external links like Selar

            $table->string('secondary_cta_label')->nullable();
            $table->string('secondary_cta_url')->nullable();
            $table->boolean('secondary_cta_new_tab')->default(false);

            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};