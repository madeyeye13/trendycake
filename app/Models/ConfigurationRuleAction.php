<?php

namespace App\Models;

use App\Enums\RuleActionTargetType;
use App\Enums\RuleActionType;
use Illuminate\Database\Eloquent\Model;

class ConfigurationRuleAction extends Model
{
    protected $fillable = ['configuration_rule_id', 'target_type', 'target_id', 'action_type', 'action_value'];

    protected $casts = [
        'target_type' => RuleActionTargetType::class,
        'action_type' => RuleActionType::class,
    ];

    public function rule()
    {
        return $this->belongsTo(ConfigurationRule::class, 'configuration_rule_id');
    }

    /** Resolve the actual target model instance based on target_type */
    public function resolveTarget(): ProductOptionValue|ProductOptionGroup|null
    {
        return match ($this->target_type) {
            RuleActionTargetType::OptionValue => ProductOptionValue::find($this->target_id),
            RuleActionTargetType::OptionGroup => ProductOptionGroup::find($this->target_id),
        };
    }
}