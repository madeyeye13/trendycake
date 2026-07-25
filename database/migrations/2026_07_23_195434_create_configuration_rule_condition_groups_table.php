<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuration_rule_condition_groups', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('configuration_rule_id');
            $table->foreign('configuration_rule_id', 'crcg_rule_id_fk')
                ->references('id')->on('configuration_rules')
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuration_rule_condition_groups');
    }
};