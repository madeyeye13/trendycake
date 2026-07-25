<?php

namespace App\Models;

use App\Enums\InventoryMovementReason;
use Illuminate\Database\Eloquent\Model;

class InventoryHistory extends Model
{
    public $timestamps = true;
    const UPDATED_AT = null; // history records are immutable — never updated after creation

    protected $table = 'inventory_history';

    protected $fillable = [
        'inventory_id', 'previous_quantity', 'quantity_changed', 'new_quantity',
        'reason', 'order_id', 'user_id',
    ];

    protected $casts = [
        'reason' => InventoryMovementReason::class,
    ];

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}