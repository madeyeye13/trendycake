<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Settings\GeneralSettings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request as RequestFacade;

class OrderService
{
    public function __construct(
        protected ShippingService $shippingService,
        protected CouponService $couponService,
    ) {}

    public function generateOrderNumber(): string
    {
        $prefix = 'TCA-' . now()->format('Ymd') . '-';

        $lastToday = Order::where('order_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $sequence = 1;

        if ($lastToday) {
            $lastSequence = (int) substr($lastToday->order_number, -4);
            $sequence = $lastSequence + 1;
        }

        return $prefix . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Creates an Order + OrderItems from the current cart, calculating the full
     * financial breakdown. Does NOT touch inventory or payment — those happen
     * later, only once payment is actually confirmed via webhook.
     */
    public function createFromCart(
        Cart $cart,
        array $contactAndAddress,
        ?string $couponCode,
        string $currencyCode,
        float $currencyRate
    ): Order {
        return DB::transaction(function () use ($cart, $contactAndAddress, $couponCode, $currencyCode, $currencyRate) {
            $subtotal = (float) $cart->total();

            // Coupon
            $discountAmount = 0;
            $coupon = null;

            if ($couponCode) {
                $result = $this->couponService->validate($couponCode, $subtotal, $contactAndAddress['customer_email']);
                if ($result['valid']) {
                    $coupon = $result['coupon'];
                    $discountAmount = $result['discount'];
                }
            }

            $discountedSubtotal = $subtotal - $discountAmount;

            // Shipping
            $shippingFee = $this->shippingService->calculate(
                $cart,
                $contactAndAddress['country'],
                $contactAndAddress['state'] ?? null,
                $contactAndAddress['city'] ?? null
            );

            // Processing fee (gateway surcharge) — calculated later once payment method is chosen,
            // since Paystack vs Flutterwave may have different rates. Zero for now at order-creation time.
            $processingFee = 0;

            // VAT — off by default, admin-toggleable (built when we wire PaymentSettings/TaxSettings)
            $vatAmount = 0;

            $total = $discountedSubtotal + ($shippingFee ?? 0) + $processingFee + $vatAmount;

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'token' => RequestFacade::cookie('guest_token'),
                'customer_name' => $contactAndAddress['customer_name'],
                'customer_email' => $contactAndAddress['customer_email'],
                'customer_phone' => $contactAndAddress['customer_phone'],
                'country' => $contactAndAddress['country'],
                'state' => $contactAndAddress['state'] ?? null,
                'city' => $contactAndAddress['city'] ?? null,
                'street_address' => $contactAndAddress['street_address'],
                'postal_code' => $contactAndAddress['postal_code'] ?? null,
                'delivery_date' => $contactAndAddress['delivery_date'] ?? null,
                'order_notes' => $contactAndAddress['order_notes'] ?? null,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'coupon_id' => $coupon?->id,
                'shipping_fee' => $shippingFee,
                'processing_fee' => $processingFee,
                'vat_amount' => $vatAmount,
                'total' => $total,
                'currency_code' => $currencyCode,
                'display_total' => $total * $currencyRate,
                'status' => 'pending',
            ]);

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'product_name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price_snapshot,
                    'line_total' => $item->line_total_snapshot,
                    'selections' => $item->selections,
                    'free_text_values' => $item->free_text_values,
                    'uploaded_files' => $item->uploaded_files,
                    'selections_display' => $item->selections_display,
                ]);
            }

            // Record coupon usage now that we have a real order to attach it to
            if ($coupon) {
                $this->couponService->recordUsage($coupon, $discountAmount, $order->id, $contactAndAddress['customer_email']);
            }

            return $order;
        });
    }

    /**
     * Recalculates and applies the processing fee once a payment method is chosen,
     * since Paystack and Flutterwave may have different rates.
     */
    public function applyProcessingFee(Order $order, string $gateway): Order
    {
        $rate = config("services.{$gateway}.processing_percentage", 1.5);
        $fixedFee = config("services.{$gateway}.processing_fixed", 0);

        $baseForFee = (float) $order->subtotal - (float) $order->discount_amount + (float) ($order->shipping_fee ?? 0);
        $processingFee = round(($baseForFee * $rate / 100) + $fixedFee, 2);

        $newTotal = $baseForFee + $processingFee + (float) $order->vat_amount;

        $order->update([
            'processing_fee' => $processingFee,
            'total' => $newTotal,
            'payment_method' => $gateway,
        ]);

        return $order;
    }
}