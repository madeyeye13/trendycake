<?php

namespace App\Enums;

enum InventoryMovementReason: string
{
    case OrderPaid = 'order_paid';
    case StockRefill = 'stock_refill';
    case ManualAdjustment = 'manual_adjustment';
    case OrderCancelled = 'order_cancelled';
    case Refund = 'refund';
    case Correction = 'correction';

    public function label(): string
    {
        return str($this->value)->replace('_', ' ')->title();
    }

    /** Movements that increase stock */
    public function isRestocking(): bool
    {
        return in_array($this, [self::StockRefill, self::OrderCancelled, self::Refund, self::Correction]);
    }
}