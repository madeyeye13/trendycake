<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    @if(! $this->cart || $this->cart->items->isEmpty())
        <div class="text-center py-20">
            <p class="text-lg font-medium">Your cart is empty</p>
            <p class="text-sm text-[var(--color-ink-muted)] mt-1">Add something to your cart before checking out.</p>
            <a href="{{ url('/shop') }}" class="inline-block mt-6 px-6 py-3 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition">
                Browse Products
            </a>
        </div>
    @else
        {{-- ===== Stepper ===== --}}
        <div class="flex items-center justify-center mb-10">
            <div class="flex items-center gap-2 sm:gap-4">
                @foreach([1 => 'Shipping', 2 => 'Review & Pay', 3 => 'Confirmation'] as $num => $label)
                    <div class="flex items-center gap-2 sm:gap-4">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold shrink-0" style="background-color: {{ $step >= $num ? 'var(--color-primary)' : 'var(--color-surface-alt)' }}; color: {{ $step >= $num ? 'white' : 'var(--color-ink-muted)' }};">
                                @if($step > $num)
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                @else
                                    {{ $num }}
                                @endif
                            </div>
                            <span class="hidden sm:inline text-sm font-medium" style="color: {{ $step >= $num ? 'var(--color-ink)' : 'var(--color-ink-muted)' }};">{{ $label }}</span>
                        </div>
                        @if($num < 3)
                            <div class="w-8 sm:w-16 h-0.5" style="background-color: {{ $step > $num ? 'var(--color-primary)' : 'var(--color-border)' }};"></div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ===== STEP 1: Shipping Info ===== --}}
        @if($step === 1)
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">

                    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5">
                        <h2 class="font-semibold mb-4">Contact Information</h2>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium mb-1.5">Full Name</label>
                                <input type="text" wire:model="customer_name" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                                @error('customer_name') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1.5">Email</label>
                                <input type="email" wire:model="customer_email" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                                @error('customer_email') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1.5">Phone</label>
                                <input type="tel" wire:model="customer_phone" placeholder="080..." class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                                @error('customer_phone') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5">
                        <h2 class="font-semibold mb-4">Delivery Address</h2>

                        <div class="space-y-4">
                            <div x-data="{ open: false }">
                                <label class="block text-sm font-medium mb-1.5">Country</label>
                                <div class="relative">
                                    <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-left">
                                        <span>{{ $country }}</span>
                                        <svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </button>
                                    <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-20">
                                        <button @click="open = false; $wire.set('country', 'Nigeria')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Nigeria</button>
                                        @foreach(['United States', 'United Kingdom', 'Canada', 'Ghana', 'South Africa', 'Germany', 'Other'] as $c)
                                            <button @click="open = false; $wire.set('country', '{{ $c }}')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">{{ $c }}</button>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            @if($country === 'Nigeria')
                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div x-data="{ open: false }">
                                        <label class="block text-sm font-medium mb-1.5">State</label>
                                        <div class="relative">
                                            <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-left">
                                                <span>{{ $state ?: 'Select state...' }}</span>
                                                <svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            </button>
                                            <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-20">
                                                @foreach($this->nigerianStates as $s)
                                                    <button @click="open = false; $wire.set('state', '{{ $s }}')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">{{ $s }}</button>
                                                @endforeach
                                            </div>
                                        </div>
                                        @error('state') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div x-data="{ open: false }">
                                        <label class="block text-sm font-medium mb-1.5">City</label>
                                        @if(! $cityNotListed)
                                            <div class="relative">
                                                <button @click="open = !open" type="button" @if(!$state) disabled @endif class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-left disabled:opacity-50">
                                                    <span>{{ $city ?: 'Select city...' }}</span>
                                                    <svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                </button>
                                                <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-20">
                                                    @foreach($this->citiesForSelectedState as $c)
                                                        <button @click="open = false; $wire.set('city', '{{ $c }}')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">{{ $c }}</button>
                                                    @endforeach
                                                </div>
                                            </div>
                                            @error('city') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                                        @else
                                            <input type="text" wire:model="custom_city" placeholder="Enter your city" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                                            @error('custom_city') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                                        @endif

                                        <label wire:ignore.self class="flex items-center gap-2 mt-2 text-xs text-[var(--color-ink-muted)] cursor-pointer select-none" x-data="{ checked: {{ $cityNotListed ? 'true' : 'false' }} }">
                                            <button type="button" @click="checked = !checked; $wire.set('cityNotListed', checked)" class="w-4 h-4 rounded border flex items-center justify-center transition shrink-0" :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface)] border-[var(--color-border)]'">
                                                <svg x-show="checked" x-cloak class="w-2.5 h-2.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                            </button>
                                            My city isn't listed
                                        </label>
                                    </div>
                                </div>
                            @else
                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium mb-1.5">State / Region</label>
                                        <input type="text" wire:model="state" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                                        @error('state') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium mb-1.5">City</label>
                                        <input type="text" wire:model="custom_city" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                                        @error('custom_city') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1.5">Postal Code</label>
                                    <input type="text" wire:model="postal_code" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                                </div>
                            @endif

                            <div>
                                <label class="block text-sm font-medium mb-1.5">Street Address</label>
                                <textarea wire:model="street_address" rows="2" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition"></textarea>
                                @error('street_address') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                            @if($shippingFeeUnavailable)
                                <p class="text-sm text-amber-600 bg-amber-50 rounded-lg px-3 py-2">
                                    We'll confirm your exact delivery fee and reach out to you after your order is placed.
                                </p>
                            @elseif($estimatedShippingFee !== null)
                                <p class="text-sm text-[var(--color-brand-emerald)] bg-green-50 rounded-lg px-3 py-2">
                                    Estimated delivery fee: ₦{{ number_format($estimatedShippingFee, 2) }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5">
                        <h2 class="font-semibold mb-4">Delivery Details</h2>
                        <div>
                            <label class="block text-sm font-medium mb-1.5">Delivery Date</label>
                            <input type="date" wire:model="delivery_date" min="{{ $this->minDeliveryDate }}" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                            <p class="text-xs text-[var(--color-ink-muted)] mt-1">We need at least {{ app(\App\Settings\GeneralSettings::class)->min_order_lead_days }} day(s) notice to prepare your order fresh.</p>
                            @error('delivery_date') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium mb-1.5">Order Notes (optional)</label>
                            <textarea wire:model="order_notes" rows="3" placeholder="Any general instructions for your whole order" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition"></textarea>
                        </div>
                    </div>

                    <button wire:click="goToStepTwo" type="button" wire:loading.attr="disabled" wire:target="goToStepTwo" class="w-full py-3 bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
                        <span wire:loading.remove wire:target="goToStepTwo">Continue to Review</span>
                        <span wire:loading wire:target="goToStepTwo">Checking...</span>
                    </button>
                </div>

                {{-- Order summary sidebar --}}
                <div class="lg:col-span-1">
                    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5 sticky top-24">
                        <h2 class="font-semibold mb-4">Order Summary</h2>
                        <div class="space-y-3 max-h-64 overflow-y-auto">
                            @foreach($this->cart->items as $item)
                                <div class="flex gap-3">
                                    <div class="w-14 h-14 rounded-lg overflow-hidden bg-[var(--color-surface-alt)] shrink-0">
                                        @if($item->product->getFirstMediaUrl('featured', 'thumb'))
                                            <img src="{{ $item->product->getFirstMediaUrl('featured', 'thumb') }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium truncate">{{ $item->product->name }}</p>
                                        <p class="text-xs text-[var(--color-ink-muted)]">Qty {{ $item->quantity }}</p>
                                    </div>
                                    <span class="text-sm font-semibold shrink-0">₦{{ number_format($item->line_total_snapshot, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="border-t border-[var(--color-border)] mt-4 pt-4 flex justify-between">
                            <span class="font-semibold">Subtotal</span>
                            <span class="font-bold">₦{{ number_format($this->cart->total(), 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- ===== STEP 2: Review & Payment ===== --}}
        @if($step === 2)
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">

                    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="font-semibold">Order Items</h2>
                            <button wire:click="backToStepOne" type="button" class="text-sm font-medium text-[var(--color-primary)] hover:underline">Edit shipping info</button>
                        </div>
                        <div class="space-y-3">
                            @foreach($this->cart->items as $item)
                                <div class="flex gap-3 pb-3 border-b border-[var(--color-border)] last:border-0 last:pb-0">
                                    <div class="w-16 h-16 rounded-lg overflow-hidden bg-[var(--color-surface-alt)] shrink-0">
                                        @if($item->product->getFirstMediaUrl('featured', 'thumb'))
                                            <img src="{{ $item->product->getFirstMediaUrl('featured', 'thumb') }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium">{{ $item->product->name }}</p>
                                        @if($item->selections_display)
                                            <p class="text-xs text-[var(--color-ink-muted)]">{{ collect($item->selections_display)->map(fn($s) => $s['value'])->join(', ') }}</p>
                                        @endif
                                        <p class="text-xs text-[var(--color-ink-muted)]">Qty {{ $item->quantity }}</p>
                                    </div>
                                    <span class="text-sm font-semibold shrink-0">₦{{ number_format($item->line_total_snapshot, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5">
                        <h2 class="font-semibold mb-3">Deliver To</h2>
                        <p class="text-sm text-[var(--color-ink-muted)]">
                            {{ $customer_name }} · {{ $customer_phone }}<br>
                            {{ $street_address }}, {{ $cityNotListed ? $custom_city : $city }}, {{ $state }}, {{ $country }}<br>
                            Delivery Date: {{ \Carbon\Carbon::parse($delivery_date)->format('M j, Y') }}
                        </p>
                    </div>

                    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5">
                        <h2 class="font-semibold mb-4">Payment Method</h2>
                        <p class="text-xs text-[var(--color-ink-muted)] mb-3">Select how you'd like to pay.</p>
                        <div class="grid sm:grid-cols-2 gap-3">
                            <button
                                wire:click="selectPaymentMethod('paystack')"
                                type="button"
                                class="p-4 rounded-lg border-2 text-left transition"
                                style="border-color: {{ $paymentMethod === 'paystack' ? 'var(--color-primary)' : 'var(--color-border)' }}; background-color: {{ $paymentMethod === 'paystack' ? 'var(--color-brand-candy-pink)' : 'transparent' }};"
                            >
                                <span class="font-semibold text-sm">Paystack</span>
                                <p class="text-xs text-[var(--color-ink-muted)] mt-1">Pay with card, bank transfer or USSD</p>
                            </button>
                            <button
                                wire:click="selectPaymentMethod('flutterwave')"
                                type="button"
                                class="p-4 rounded-lg border-2 text-left transition"
                                style="border-color: {{ $paymentMethod === 'flutterwave' ? 'var(--color-primary)' : 'var(--color-border)' }}; background-color: {{ $paymentMethod === 'flutterwave' ? 'var(--color-brand-candy-pink)' : 'transparent' }};"
                            >
                                <span class="font-semibold text-sm">Flutterwave</span>
                                <p class="text-xs text-[var(--color-ink-muted)] mt-1">Pay with card, bank transfer or mobile money</p>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Summary + Coupon --}}
                <div class="lg:col-span-1">
                    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5 sticky top-24">
                        <h2 class="font-semibold mb-4">Order Summary</h2>

                        <div class="mb-5">
                            <label class="block text-sm font-medium mb-1.5">Coupon Code</label>
                            @if($appliedCouponId)
                                <div class="flex items-center justify-between px-3 py-2 rounded-lg bg-green-50 border border-green-200">
                                    <span class="text-sm font-medium text-green-700">{{ strtoupper($couponCode) }} applied</span>
                                    <button wire:click="removeCoupon" type="button" class="text-xs text-red-600 hover:underline">Remove</button>
                                </div>
                            @else
                                <div class="flex gap-2">
                                    <input type="text" wire:model="couponCode" placeholder="Enter code" class="flex-1 px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                                    <button wire:click="applyCoupon" type="button" wire:loading.attr="disabled" wire:target="applyCoupon" class="px-4 py-2 rounded-lg border border-[var(--color-border)] text-sm font-medium hover:bg-[var(--color-surface-alt)] transition">Apply</button>
                                </div>
                                @if($couponError)
                                    <p class="text-xs text-red-500 mt-1.5">{{ $couponError }}</p>
                                @endif
                            @endif
                        </div>

                        <div class="border-t border-[var(--color-border)] pt-4 space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-[var(--color-ink-muted)]">Subtotal</span>
                                <span class="font-medium">₦{{ number_format($this->orderTotals['subtotal'], 2) }}</span>
                            </div>
                            @if($this->orderTotals['discount'] > 0)
                                <div class="flex justify-between text-sm">
                                    <span class="text-[var(--color-brand-emerald)]">Discount</span>
                                    <span class="font-medium text-[var(--color-brand-emerald)]">−₦{{ number_format($this->orderTotals['discount'], 2) }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between text-sm">
                                <span class="text-[var(--color-ink-muted)]">Shipping</span>
                                <span class="font-medium">{{ $this->orderTotals['shipping'] !== null ? '₦' . number_format($this->orderTotals['shipping'], 2) : 'TBD' }}</span>
                            </div>
                            @if($this->orderTotals['vat'] > 0)
                                <div class="flex justify-between text-sm">
                                    <span class="text-[var(--color-ink-muted)]">VAT ({{ $this->vatPercentage }}%)</span>
                                    <span class="font-medium">₦{{ number_format($this->orderTotals['vat'], 2) }}</span>
                                </div>
                            @endif
                            @if($paymentMethod)
                                <div class="flex justify-between text-sm">
                                    <span class="text-[var(--color-ink-muted)]">Processing Fee ({{ ucfirst($paymentMethod) }})</span>
                                    <span class="font-medium">₦{{ number_format($this->orderTotals['processing_fee'], 2) }}</span>
                                </div>
                            @else
                                <p class="text-xs text-[var(--color-ink-muted)] italic">Select a payment method to see the processing fee.</p>
                            @endif
                        </div>

                        <div class="border-t border-[var(--color-border)] mt-4 pt-4 flex justify-between">
                            <span class="font-semibold">Total</span>
                            <span class="font-bold text-lg">₦{{ number_format($this->orderTotals['total'], 2) }}</span>
                        </div>

                        <button wire:click="placeOrder" type="button" wire:loading.attr="disabled" wire:target="placeOrder" @if(!$paymentMethod) disabled @endif class="w-full mt-5 py-3 bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-50 disabled:cursor-not-allowed">
                            <span wire:loading.remove wire:target="placeOrder">Place Order</span>
                            <span wire:loading wire:target="placeOrder">Processing...</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        {{-- ===== STEP 3: Confirmation (placeholder until payment gateway is wired) ===== --}}
        @if($step === 3 && $createdOrder)
            <div class="text-center py-16">
                <svg class="w-16 h-16 mx-auto text-[var(--color-brand-emerald)] mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.286z"/></svg>
                <h2 class="text-xl font-bold">Order Created</h2>
                <p class="text-[var(--color-ink-muted)] mt-2">Order Number: <strong>{{ $createdOrder->order_number }}</strong></p>
                <p class="text-sm text-[var(--color-ink-muted)] mt-1 max-w-md mx-auto">
                    Payment gateway integration is coming next — for now, this confirms your order was created correctly with a total of ₦{{ number_format($createdOrder->total, 2) }}.
                </p>
            </div>
        @endif

    @endif
</div>