<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable(); // nullable in case a product is later deleted — history preserved
            $table->foreignId('product_variant_id')->nullable();

            $table->string('product_name'); // snapshotted — survives product renames/deletion
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('line_total', 12, 2);

            $table->json('selections')->nullable();
            $table->json('free_text_values')->nullable();
            $table->json('uploaded_files')->nullable();
            $table->json('selections_display')->nullable();

            $table->timestamps();

            $table->index(['order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};