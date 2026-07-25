<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();

            $table->unsignedInteger('quantity')->default(1);

            $table->json('selections')->nullable();        // [product_option_group_id => product_option_value_id]
            $table->json('free_text_values')->nullable();   // [product_option_group_id => "Happy Birthday Sarah!"]
            $table->json('uploaded_files')->nullable();     // [product_option_group_id => "storage/path.jpg"]
            $table->json('selections_display')->nullable(); // [{"group": "Size", "value": "8\""}, ...] — human-readable snapshot

            $table->decimal('unit_price_snapshot', 12, 2);
            $table->decimal('line_total_snapshot', 12, 2);

            $table->timestamps();

            $table->index(['cart_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};