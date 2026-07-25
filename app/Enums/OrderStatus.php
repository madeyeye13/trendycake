<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case AwaitingPayment = 'awaiting_payment';
    case Paid = 'paid';
    case Processing = 'processing';
    case Ready = 'ready';
    case OutForDelivery = 'out_for_delivery';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case Refunded = 'refunded';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::AwaitingPayment => 'Awaiting Payment',
            self::Paid => 'Paid',
            self::Processing => 'Processing',
            self::Ready => 'Ready',
            self::OutForDelivery => 'Out for Delivery',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
            self::Refunded => 'Refunded',
            self::Failed => 'Failed',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending, self::AwaitingPayment => 'warning',
            self::Paid, self::Processing, self::Ready, self::OutForDelivery => 'info',
            self::Completed => 'success',
            self::Cancelled, self::Failed => 'danger',
            self::Refunded => 'neutral',
        };
    }

    /** Statuses that should trigger stock deduction if not already deducted */
    public static function stockDeductingStatuses(): array
    {
        return [self::Paid];
    }

    /** Statuses that should trigger stock restoration */
    public static function stockRestoringStatuses(): array
    {
        return [self::Cancelled, self::Refunded];
    }
}