<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class OptionValue extends Model implements HasMedia
{
    use SoftDeletes, InteractsWithMedia;

    protected $fillable = [
        'option_group_id', 'name', 'slug', 'sort_order', 'is_active', 'meta',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'meta' => 'array',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('swatch')->singleFile();
    }

    public function registerMediaConversions(?\Spatie\MediaLibrary\MediaCollections\Models\Media $media = null): void
{
    $this->addMediaConversion('thumb')->width(80)->height(80)->sharpen(10)->nonQueued();
}

    public function optionGroup()
    {
        return $this->belongsTo(OptionGroup::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}