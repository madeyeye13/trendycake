<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['token', 'customer_id'];

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function total(): float
    {
        return $this->items->sum('line_total_snapshot');
    }

    public function itemCount(): int
    {
        return $this->items->sum('quantity');
    }
}