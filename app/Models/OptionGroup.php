<?php

namespace App\Models;

use App\Enums\OptionDisplayType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OptionGroup extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'description', 'display_type',
        'is_required', 'is_active', 'sort_order',
        'min_selections', 'max_selections',
        'min_characters', 'max_characters',
        'accepted_file_types', 'max_file_size_kb',
    ];

    protected $casts = [
        'display_type' => OptionDisplayType::class,
        'is_required' => 'boolean',
        'is_active' => 'boolean',
        'accepted_file_types' => 'array',
    ];

    public function values()
    {
        return $this->hasMany(OptionValue::class)->orderBy('sort_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}