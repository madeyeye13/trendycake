<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUsage;
use Illuminate\Support\Facades\Request as RequestFacade;

class CouponService
{
    /**
     * Validates a coupon code against a cart subtotal and the current guest/customer.
     * Returns ['valid' => bool, 'message' => string, 'coupon' => ?Coupon, 'discount' => float]
     */
    public function validate(string $code, float $subtotal, ?string $customerEmail = null): array
    {
        $coupon = Coupon::active()->where('code', strtoupper(trim($code)))->first();

        if (! $coupon) {
            return ['valid' => false, 'message' => 'This coupon code does not exist.', 'coupon' => null, 'discount' => 0];
        }

        if ($coupon->isExpired()) {
            return ['valid' => false, 'message' => 'This coupon has expired.', 'coupon' => null, 'discount' => 0];
        }

        if ($coupon->hasReachedUsageLimit()) {
            return ['valid' => false, 'message' => 'This coupon has reached its usage limit.', 'coupon' => null, 'discount' => 0];
        }

        if ($coupon->min_order_amount && $subtotal < (float) $coupon->min_order_amount) {
            return [
                'valid' => false,
                'message' => 'This coupon requires a minimum order of ₦' . number_format($coupon->min_order_amount, 2) . '.',
                'coupon' => null,
                'discount' => 0,
            ];
        }

        if ($coupon->per_customer_limit !== null) {
            $token = RequestFacade::cookie('guest_token');

            $usageCount = CouponUsage::where('coupon_id', $coupon->id)
                ->where(function ($q) use ($token, $customerEmail) {
                    $q->where('token', $token);
                    if ($customerEmail) {
                        $q->orWhere('customer_email', $customerEmail);
                    }
                })
                ->count();

            if ($usageCount >= $coupon->per_customer_limit) {
                return ['valid' => false, 'message' => 'You have already used this coupon the maximum number of times.', 'coupon' => null, 'discount' => 0];
            }
        }

        $discount = $coupon->calculateDiscount($subtotal);

        return ['valid' => true, 'message' => 'Coupon applied!', 'coupon' => $coupon, 'discount' => $discount];
    }

    /**
     * Records that a coupon was used — called only once an order is actually placed,
     * never at validation time, so browsing/testing a code doesn't consume its usage limit.
     */
    public function recordUsage(Coupon $coupon, float $discountAmount, ?int $orderId, ?string $customerEmail = null): CouponUsage
    {
        return CouponUsage::create([
            'coupon_id' => $coupon->id,
            'token' => RequestFacade::cookie('guest_token'),
            'customer_email' => $customerEmail,
            'order_id' => $orderId,
            'discount_amount' => $discountAmount,
        ]);
    }
}