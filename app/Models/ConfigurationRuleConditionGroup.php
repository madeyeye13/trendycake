<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfigurationRuleConditionGroup extends Model
{
    protected $fillable = ['configuration_rule_id', 'sort_order'];

    public function rule()
    {
        return $this->belongsTo(ConfigurationRule::class, 'configuration_rule_id');
    }

    public function conditions()
    {
        return $this->hasMany(ConfigurationRuleCondition::class);
    }
}