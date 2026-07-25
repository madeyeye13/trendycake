<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->uuid('token')->nullable();

            $table->string('customer_name')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('customer_phone')->nullable();

            $table->string('occasion')->nullable();
            $table->unsignedInteger('guest_count')->nullable();
            $table->unsignedInteger('tier_count')->nullable();
            $table->decimal('budget', 12, 2)->nullable();
            $table->date('delivery_date')->nullable();
            $table->text('notes')->nullable();

            $table->string('status')->default('pending'); // QuoteRequestStatus enum
            $table->decimal('quoted_price', 12, 2)->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_requests');
    }
};