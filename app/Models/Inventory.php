<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = ['inventoriable_type', 'inventoriable_id', 'quantity', 'low_stock_threshold', 'track_inventory'];

    protected $casts = [
        'track_inventory' => 'boolean',
    ];

    public function inventoriable()
    {
        return $this->morphTo();
    }

    public function history()
    {
        return $this->hasMany(InventoryHistory::class);
    }

    public function isLowStock(): bool
    {
        return $this->low_stock_threshold !== null && $this->quantity <= $this->low_stock_threshold;
    }

    public function isOutOfStock(): bool
    {
        return $this->track_inventory && $this->quantity <= 0;
    }
}