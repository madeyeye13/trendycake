<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ProductVariant extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'product_id', 'sku', 'barcode', 'price_override', 'weight', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'price_override' => 'decimal:2',
        'weight' => 'decimal:3',
        'is_active' => 'boolean',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('gallery');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function optionValues()
    {
        return $this->belongsToMany(ProductOptionValue::class, 'product_variant_option_values');
    }

    public function inventory()
    {
        return $this->morphOne(Inventory::class, 'inventoriable');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Gallery images — falls back to parent product's gallery if this variant has none */
    public function galleryMedia()
    {
        $own = $this->getMedia('gallery');

        return $own->isNotEmpty() ? $own : $this->product->getMedia('gallery');
    }
}