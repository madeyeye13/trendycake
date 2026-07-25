<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'token', 'customer_id',
        'customer_name', 'customer_email', 'customer_phone',
        'country', 'state', 'city', 'street_address', 'postal_code',
        'delivery_date', 'order_notes',
        'subtotal', 'discount_amount', 'coupon_id', 'shipping_fee', 'processing_fee', 'vat_amount', 'total',
        'currency_code', 'display_total',
        'status', 'payment_method', 'payment_reference',
        'tracking_number', 'tracking_url', 'driver_name', 'driver_phone', 'shipped_at', 'delivered_at',
    ];

    protected $casts = [
        'status' => OrderStatus::class,
        'delivery_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'processing_fee' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'display_total' => 'decimal:2',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, [
            OrderStatus::Pending,
            OrderStatus::AwaitingPayment,
            OrderStatus::Paid,
            OrderStatus::Processing,
        ]);
    }

    public function canAddressBeChanged(): bool
    {
        return $this->canBeCancelled(); // same rule — locked once shipped
    }
}