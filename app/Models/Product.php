<?php

namespace App\Models;

use App\Enums\InventoryMode;
use App\Enums\ProductStatus;
use App\Enums\ProductType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia
{
    use SoftDeletes, InteractsWithMedia;

    protected $fillable = [
        'name', 'slug', 'short_description', 'description',
        'product_type', 'inventory_mode', 'status', 'base_price',
        'is_featured', 'sort_order', 'meta_title', 'meta_description',
    ];

    protected $casts = [
        'product_type' => ProductType::class,
        'inventory_mode' => InventoryMode::class,
        'status' => ProductStatus::class,
        'base_price' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured')->singleFile();
        $this->addMediaCollection('gallery');
    }

    public function registerMediaConversions(?\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null): void
    {
        $this->addMediaConversion('thumb')->width(200)->height(200)->sharpen(10)->nonQueued();
        $this->addMediaConversion('medium')->width(600)->height(600)->sharpen(10)->nonQueued();
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_categories')
            ->withPivot('is_primary')
            ->withTimestamps();
    }

    public function primaryCategory()
    {
        return $this->belongsToMany(Category::class, 'product_categories')
            ->wherePivot('is_primary', true)
            ->withTimestamps();
    }

    public function optionGroups()
    {
        return $this->hasMany(ProductOptionGroup::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function configurationRules()
    {
        return $this->hasMany(ConfigurationRule::class);
    }

    public function inventory()
    {
        return $this->morphOne(Inventory::class, 'inventoriable');
    }

    public function scopePublished($query)
    {
        return $query->where('status', ProductStatus::Published);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(ProductReview::class)->approved();
    }

    public function averageRating(): float
    {
        return round($this->approvedReviews()->avg('rating') ?? 0, 1);
    }

    public function reviewCount(): int
    {
        return $this->approvedReviews()->count();
    }


}