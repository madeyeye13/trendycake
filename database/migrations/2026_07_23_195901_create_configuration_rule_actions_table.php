<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuration_rule_actions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('configuration_rule_id');
            $table->foreign('configuration_rule_id', 'cra_rule_id_fk')
                ->references('id')->on('configuration_rules')
                ->cascadeOnDelete();

            $table->string('target_type'); // RuleActionTargetType enum
            $table->unsignedBigInteger('target_id'); // points to product_option_values.id or product_option_groups.id depending on target_type
            $table->string('action_type'); // RuleActionType enum
            $table->string('action_value')->nullable();
            $table->timestamps();

            $table->index(['target_type', 'target_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuration_rule_actions');
    }
};