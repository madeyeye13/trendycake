<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuration_rule_conditions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('configuration_rule_condition_group_id');
            $table->foreign('configuration_rule_condition_group_id', 'crc_group_id_fk')
                ->references('id')->on('configuration_rule_condition_groups')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('option_value_id');
            $table->foreign('option_value_id', 'crc_option_value_id_fk')
                ->references('id')->on('option_values')
                ->cascadeOnDelete();

            $table->string('match_type'); // RuleConditionMatchType enum
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuration_rule_conditions');
    }
};