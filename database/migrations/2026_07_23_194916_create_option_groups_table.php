<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('option_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('display_type'); // backed by OptionDisplayType enum — string, not DB enum, per our extensibility rule
            $table->boolean('is_required')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);

            // Validation constraints — nullable, only relevant depending on display_type
            $table->unsignedInteger('min_selections')->nullable();
            $table->unsignedInteger('max_selections')->nullable();
            $table->unsignedInteger('min_characters')->nullable();
            $table->unsignedInteger('max_characters')->nullable();
            $table->json('accepted_file_types')->nullable(); // e.g. ["jpg","png","pdf"]
            $table->unsignedInteger('max_file_size_kb')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('option_groups');
    }
};