<?php

namespace App\Models;

use App\Enums\RuleConditionMatchType;
use Illuminate\Database\Eloquent\Model;

class ConfigurationRuleCondition extends Model
{
    protected $fillable = ['configuration_rule_condition_group_id', 'option_value_id', 'match_type'];

    protected $casts = [
        'match_type' => RuleConditionMatchType::class,
    ];

    public function conditionGroup()
    {
        return $this->belongsTo(ConfigurationRuleConditionGroup::class, 'configuration_rule_condition_group_id');
    }

    public function optionValue()
    {
        return $this->belongsTo(OptionValue::class);
    }
}