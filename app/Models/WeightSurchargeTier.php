<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeightSurchargeTier extends Model
{
    protected $fillable = ['min_weight_kg', 'max_weight_kg', 'surcharge', 'sort_order'];

    protected $casts = [
        'min_weight_kg' => 'decimal:3',
        'max_weight_kg' => 'decimal:3',
        'surcharge' => 'decimal:2',
    ];
}