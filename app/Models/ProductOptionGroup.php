<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductOptionGroup extends Model
{
    protected $fillable = [
        'product_id', 'option_group_id',
        'is_required_override', 'min_selections_override', 'max_selections_override',
        'sort_order_override', 'is_active',
    ];

    protected $casts = [
        'is_required_override' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function optionGroup()
    {
        return $this->belongsTo(OptionGroup::class);
    }

    public function optionValues()
    {
        return $this->hasMany(ProductOptionValue::class);
    }

    /** Resolve effective required flag: override takes precedence, else falls back to the group's own default */
    public function isRequired(): bool
    {
        return $this->is_required_override ?? $this->optionGroup->is_required;
    }
}