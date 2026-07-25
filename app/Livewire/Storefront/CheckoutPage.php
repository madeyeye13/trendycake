<?php

namespace App\Livewire\Storefront;

use App\Models\ShippingZone;
use App\Services\CartService;
use App\Services\ShippingService;
use App\Settings\GeneralSettings;
use Livewire\Component;
use App\Models\Order;
use App\Services\CouponService;
use App\Services\OrderService;
use App\Settings\TaxSettings;
use App\Services\Payments\PaymentGatewayFactory;

class CheckoutPage extends Component
{
    public int $step = 1;

    // Contact
    public string $customer_name = '';
    public string $customer_email = '';
    public string $customer_phone = '';

    // Address
    public string $country = 'Nigeria';
    public string $state = '';
    public string $city = '';
    public bool $cityNotListed = false;
    public string $custom_city = '';
    public string $street_address = '';
    public string $postal_code = '';

    public string $delivery_date = '';
    public string $order_notes = '';

    public ?float $estimatedShippingFee = null;
    public bool $shippingFeeUnavailable = false;

    // Step 2
    public string $couponCode = '';
    public ?float $couponDiscount = null;
    public ?string $couponError = null;
    public ?int $appliedCouponId = null;

    public ?string $paymentMethod = null;
    public ?Order $createdOrder = null;

    public float $processingFee = 0;

    public function mount()
    {
        $general = app(GeneralSettings::class);
        $this->delivery_date = now()->addDays($general->min_order_lead_days)->format('Y-m-d');
    }

    protected function rules(): array
    {
        $rules = [
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string'],
            'street_address' => ['required', 'string', 'max:500'],
            'delivery_date' => ['required', 'date', 'after_or_equal:' . $this->minDeliveryDate()],
            'order_notes' => ['nullable', 'string', 'max:1000'],
        ];

        if ($this->country === 'Nigeria') {
            $rules['state'] = ['required', 'string'];

            if ($this->cityNotListed) {
                $rules['custom_city'] = ['required', 'string', 'max:255'];
            } else {
                $rules['city'] = ['required', 'string'];
            }
        } else {
            $rules['state'] = ['required', 'string', 'max:255']; // free text region/state
            $rules['custom_city'] = ['required', 'string', 'max:255'];
            $rules['postal_code'] = ['nullable', 'string', 'max:20'];
        }

        return $rules;
    }

    protected function minDeliveryDate(): string
    {
        return now()->addDays(app(GeneralSettings::class)->min_order_lead_days)->format('Y-m-d');
    }

    public function getMinDeliveryDateProperty(): string
    {
        return $this->minDeliveryDate();
    }

    public function getNigerianStatesProperty()
    {
        return ShippingZone::whereNull('city')->orderBy('state')->pluck('state');
    }

    public function getCitiesForSelectedStateProperty()
    {
        if (! $this->state) {
            return collect();
        }

        return ShippingZone::where('state', $this->state)->whereNotNull('city')->orderBy('city')->pluck('city');
    }

    public function updatedState()
    {
        $this->city = '';
        $this->cityNotListed = false;
        $this->recalculateShipping();
    }

    public function updatedCity()
    {
        $this->recalculateShipping();
    }

    public function updatedCityNotListed()
    {
        $this->city = '';
        $this->recalculateShipping();
    }

    public function updatedCountry()
    {
        $this->state = '';
        $this->city = '';
        $this->custom_city = '';
        $this->recalculateShipping();
    }

    protected function recalculateShipping()
    {
        if ($this->country !== 'Nigeria') {
            $this->estimatedShippingFee = null;
            $this->shippingFeeUnavailable = true;
            return;
        }

        if (! $this->state || (! $this->city && ! $this->cityNotListed)) {
            $this->estimatedShippingFee = null;
            $this->shippingFeeUnavailable = false;
            return;
        }

        $cart = app(CartService::class)->getCart();

        if (! $cart) {
            return;
        }

        $fee = app(ShippingService::class)->calculate($cart, $this->country, $this->state, $this->cityNotListed ? null : $this->city);

        if ($fee === null) {
            $this->estimatedShippingFee = null;
            $this->shippingFeeUnavailable = true;
        } else {
            $this->estimatedShippingFee = $fee;
            $this->shippingFeeUnavailable = false;
        }
    }

    public function goToStepTwo()
    {
        $this->validate();
        $this->step = 2;
    }

    public function backToStepOne()
    {
        $this->step = 1;
    }

    public function getCartProperty()
    {
        return app(CartService::class)->getCart();
    }

    public function applyCoupon()
{
    $this->couponError = null;

    if (! $this->couponCode) {
        return;
    }

    $subtotal = (float) $this->cart->total();
    $result = app(CouponService::class)->validate($this->couponCode, $subtotal, $this->customer_email);

    if (! $result['valid']) {
        $this->couponError = $result['message'];
        $this->couponDiscount = null;
        $this->appliedCouponId = null;
        return;
    }

    $this->couponDiscount = $result['discount'];
    $this->appliedCouponId = $result['coupon']->id;
    $this->dispatch('toast-now', type: 'success', message: 'Coupon applied!');
}

public function removeCoupon()
{
    $this->couponCode = '';
    $this->couponDiscount = null;
    $this->appliedCouponId = null;
    $this->couponError = null;
}

public function getVatEnabledProperty(): bool
{
    return app(TaxSettings::class)->vat_enabled;
}

public function getVatPercentageProperty(): float
{
    return app(TaxSettings::class)->vat_percentage;
}

public function getOrderTotalsProperty(): array
{
    $subtotal = (float) $this->cart->total();
    $discount = $this->couponDiscount ?? 0;
    $afterDiscount = $subtotal - $discount;

    $shipping = $this->estimatedShippingFee;

    $vat = $this->vatEnabled ? round($afterDiscount * ($this->vatPercentage / 100), 2) : 0;

    $total = $afterDiscount + ($shipping ?? 0) + $this->processingFee + $vat;

    return [
        'subtotal' => $subtotal,
        'discount' => $discount,
        'shipping' => $shipping,
        'processing_fee' => $this->processingFee,
        'vat' => $vat,
        'total' => $total,
    ];
}

public function selectPaymentMethod(string $method)
{
    $this->paymentMethod = $method;

    $rate = config("services.{$method}.processing_percentage", 1.5);
    $fixedFee = config("services.{$method}.processing_fixed", 0);

    $subtotal = (float) $this->cart->total();
    $discount = $this->couponDiscount ?? 0;
    $afterDiscount = $subtotal - $discount;
    $shipping = $this->estimatedShippingFee ?? 0;

    $baseForFee = $afterDiscount + $shipping;

    $this->processingFee = round(($baseForFee * $rate / 100) + $fixedFee, 2);
}

public function placeOrder()
{
    if (! $this->paymentMethod) {
        $this->dispatch('toast-now', type: 'error', message: 'Please select a payment method.');
        return;
    }

    $order = app(OrderService::class)->createFromCart(
        cart: $this->cart,
        contactAndAddress: [
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email,
            'customer_phone' => $this->customer_phone,
            'country' => $this->country,
            'state' => $this->state,
            'city' => $this->cityNotListed ? $this->custom_city : $this->city,
            'street_address' => $this->street_address,
            'postal_code' => $this->postal_code,
            'delivery_date' => $this->delivery_date,
            'order_notes' => $this->order_notes,
        ],
        couponCode: $this->appliedCouponId ? $this->couponCode : null,
        currencyCode: 'NGN',
        currencyRate: 1.0
    );

    app(OrderService::class)->applyProcessingFee($order, $this->paymentMethod);
    $order->update(['status' => 'awaiting_payment']);

    try {
        $gateway = PaymentGatewayFactory::make($this->paymentMethod);
        $redirectUrl = $gateway->initialize($order->fresh());

        \App\Models\Payment::create([
            'order_id' => $order->id,
            'gateway' => $this->paymentMethod,
            'reference' => $order->order_number,
            'amount' => $order->fresh()->total,
            'status' => 'pending',
        ]);

        return $this->redirect($redirectUrl);
    } catch (\Throwable $e) {
        $this->dispatch('toast-now', type: 'error', message: 'We could not start your payment. Please try again or choose a different payment method.');
        \Illuminate\Support\Facades\Log::error('Payment initialization failed', ['order' => $order->order_number, 'error' => $e->getMessage()]);
    }
}

    public function render()
    {
        return view('livewire.storefront.checkout-page')->layout('components.layouts.app', [
            'title' => 'Checkout',
        ]);
    }
}