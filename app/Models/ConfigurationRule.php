<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfigurationRule extends Model
{
    protected $fillable = ['product_id', 'name', 'priority', 'is_active'];

    protected $casts = [
        'priority' => 'integer',
        'is_active' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function conditionGroups()
    {
        return $this->hasMany(ConfigurationRuleConditionGroup::class)->orderBy('sort_order');
    }

    public function actions()
    {
        return $this->hasMany(ConfigurationRuleAction::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}