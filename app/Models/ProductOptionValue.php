<?php

namespace App\Models;

use App\Enums\PriceRuleType;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ProductOptionValue extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'product_option_group_id', 'option_value_id',
        'price_type', 'price_amount',
        'is_default', 'is_active', 'sort_order_override', 'sku_override',
        'available_from', 'available_until', 'meta',
    ];

    protected $casts = [
        'price_type' => PriceRuleType::class,
        'price_amount' => 'decimal:2',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'available_from' => 'datetime',
        'available_until' => 'datetime',
        'meta' => 'array',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('swatch')->singleFile();
    }

    public function productOptionGroup()
    {
        return $this->belongsTo(ProductOptionGroup::class);
    }

    public function optionValue()
    {
        return $this->belongsTo(OptionValue::class);
    }

    public function inventory()
    {
        return $this->morphOne(Inventory::class, 'inventoriable');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Is this option value currently within its seasonal availability window (if any)? */
    public function isCurrentlyAvailable(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $now = now();

        if ($this->available_from && $now->lt($this->available_from)) {
            return false;
        }

        if ($this->available_until && $now->gt($this->available_until)) {
            return false;
        }

        return true;
    }
}