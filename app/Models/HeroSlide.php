<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = [
    'title', 'highlight_text', 'subtitle', 'description', 'image_path',
    'layout_type', 'overlay_opacity', 'text_color',
    'primary_cta_label', 'primary_cta_url', 'primary_cta_new_tab',
    'secondary_cta_label', 'secondary_cta_url', 'secondary_cta_new_tab',
    'is_active', 'sort_order',
];

    protected $casts = [
        'is_active' => 'boolean',
        'primary_cta_new_tab' => 'boolean',
        'secondary_cta_new_tab' => 'boolean',
        'overlay_opacity' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function renderedTitle(): string
{
    $safeTitle = e($this->title);

    if (! $this->highlight_text) {
        return $safeTitle;
    }

    $safeHighlight = e($this->highlight_text);

    if (! str_contains($safeTitle, $safeHighlight)) {
        return $safeTitle;
    }

    return str_replace(
        $safeHighlight,
        '<span class="text-[var(--color-primary)]">' . $safeHighlight . '</span>',
        $safeTitle
    );
}
}