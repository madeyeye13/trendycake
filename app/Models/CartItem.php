<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id', 'product_id', 'product_variant_id', 'quantity',
        'selections', 'free_text_values', 'uploaded_files', 'selections_display',
        'unit_price_snapshot', 'line_total_snapshot',
    ];

    protected $casts = [
        'selections' => 'array',
        'free_text_values' => 'array',
        'uploaded_files' => 'array',
        'selections_display' => 'array',
        'unit_price_snapshot' => 'decimal:2',
        'line_total_snapshot' => 'decimal:2',
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}