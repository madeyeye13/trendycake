<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Currency extends Model
{
    protected $fillable = [
        'code', 'symbol', 'name', 'exchange_rate',
        'decimal_places', 'is_default', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'exchange_rate' => 'decimal:6',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public static function default(): self
    {
        return static::where('is_default', true)->firstOrFail();
    }

    /** Convert an amount stored in base currency (NGN) to this currency */
    public function convert(float $baseAmount): float
    {
        return round($baseAmount * (float) $this->exchange_rate, $this->decimal_places);
    }
}