<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-2xl lg:text-3xl font-bold mb-8">Your Cart</h1>

    @if(! $this->cart || $this->cart->items->isEmpty())
        <div class="text-center py-20">
            <svg class="w-16 h-16 mx-auto text-[var(--color-ink-muted)] mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.98-4.756 2.545-7.324a1.125 1.125 0 00-1.09-1.386H5.25M7.5 14.25L5.106 5.272M7.5 14.25L4.5 20.25m0 0h1.5m9-1.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm7.5 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" /></svg>
            <p class="text-lg font-medium">Your cart is empty</p>
            <p class="text-sm text-[var(--color-ink-muted)] mt-1">Looks like you haven't added anything yet.</p>
            <a href="{{ url('/shop') }}" class="inline-block mt-6 px-6 py-3 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition">
                Continue Shopping
            </a>
        </div>
    @else
        <div
            x-data="{
                itemTotals: {},
                get grandTotal() {
                    const rate = ($store.currency.active) || { symbol: '₦', rate: 1, decimals: 2 };
                    const sumNgn = Object.values(this.itemTotals).reduce((a, b) => a + b, 0);
                    const converted = sumNgn * rate.rate;
                    return rate.symbol + converted.toLocaleString(undefined, { minimumFractionDigits: rate.decimals, maximumFractionDigits: rate.decimals });
                }
            }"
            x-init="
                @foreach($this->cart->items as $item)
                    itemTotals[{{ $item->id }}] = {{ (float) $item->quantity * (float) $item->unit_price_snapshot }};
                @endforeach
            "
            x-on:cart-qty-sync.window="if (typeof $event.detail.unitPrice === 'number') { itemTotals[$event.detail.itemId] = $event.detail.qty * $event.detail.unitPrice }"
            class="grid lg:grid-cols-3 gap-8"
        >
            {{-- Items --}}
            <div class="lg:col-span-2 space-y-4">
                @foreach($this->cart->items as $item)
                    <div class="flex gap-4 p-4 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl" wire:key="cart-item-{{ $item->id }}">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-lg overflow-hidden bg-[var(--color-surface-alt)] shrink-0">
                            @if($item->product->getFirstMediaUrl('featured', 'thumb'))
                                <img src="{{ $item->product->getFirstMediaUrl('featured', 'thumb') }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <a href="{{ url('/product/' . $item->product->slug) }}" class="font-semibold text-sm hover:text-[var(--color-primary)] transition">{{ $item->product->name }}</a>

                                    @if($item->selections_display)
                                        <p class="text-xs text-[var(--color-ink-muted)] mt-1">
                                            {{ collect($item->selections_display)->map(fn($s) => "{$s['group']}: {$s['value']}")->join(', ') }}
                                        </p>
                                    @endif
                                </div>
                                <button wire:click="removeItem({{ $item->id }})" type="button" class="text-[var(--color-ink-muted)] hover:text-red-600 transition shrink-0">
                                    <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                            </div>

                            <div
                                wire:ignore
                                x-data="{
                                    qty: {{ $item->quantity }},
                                    unitPrice: {{ (float) $item->unit_price_snapshot }},
                                    syncTimer: null,
                                    sync() {
                                        clearTimeout(this.syncTimer);
                                        this.syncTimer = setTimeout(() => {
                                            $wire.updateQuantity({{ $item->id }}, this.qty);
                                        }, 500);
                                        window.dispatchEvent(new CustomEvent('cart-qty-sync', { detail: { itemId: {{ $item->id }}, qty: this.qty, unitPrice: {{ (float) $item->unit_price_snapshot }} } }));
                                    },
                                    get lineTotalDisplay() {
                                        const rate = ($store.currency.active) || { symbol: '₦', rate: 1, decimals: 2 };
                                        const converted = this.qty * this.unitPrice * rate.rate;
                                        return rate.symbol + converted.toLocaleString(undefined, { minimumFractionDigits: rate.decimals, maximumFractionDigits: rate.decimals });
                                    }
                                }"
                                x-on:cart-qty-sync.window="if ($event.detail.itemId === {{ $item->id }} && $event.detail.qty !== qty) { qty = $event.detail.qty }"
                                class="flex items-center justify-between mt-3"
                            >
                                <div class="flex items-center border border-[var(--color-border)] rounded-lg overflow-hidden">
                                    <button
                                        @click="if (qty > 1) { qty--; sync() }"
                                        type="button"
                                        class="w-8 h-8 flex items-center justify-center hover:bg-[var(--color-surface-alt)] transition"
                                    >
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/></svg>
                                    </button>
                                    <span class="w-8 text-center text-sm font-medium" x-text="qty"></span>
                                    <button
                                        @click="qty++; sync()"
                                        type="button"
                                        class="w-8 h-8 flex items-center justify-center hover:bg-[var(--color-surface-alt)] transition"
                                    >
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    </button>
                                </div>

                                <span class="text-sm font-semibold" x-text="lineTotalDisplay"></span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Summary --}}
            <div class="lg:col-span-1">
                <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5 sticky top-24">
                    <h2 class="font-semibold mb-4">Order Summary</h2>

                    {{-- Coupon box — visual only for now, logic lands with Checkout --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium mb-1.5">Coupon Code</label>
                        <div class="flex gap-2">
                            <input type="text" placeholder="Enter code" disabled class="flex-1 px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-sm opacity-60 cursor-not-allowed">
                            <button type="button" disabled class="px-4 py-2 rounded-lg border border-[var(--color-border)] text-sm font-medium opacity-60 cursor-not-allowed">Apply</button>
                        </div>
                        <p class="text-xs text-[var(--color-ink-muted)] mt-1.5">Coupons will be available at checkout.</p>
                    </div>

                    <div class="border-t border-[var(--color-border)] pt-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-[var(--color-ink-muted)]">Subtotal</span>
                            <span class="font-medium" x-text="grandTotal"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-[var(--color-ink-muted)]">Delivery</span>
                            <span class="text-[var(--color-ink-muted)]">Calculated at checkout</span>
                        </div>
                    </div>

                    <div class="border-t border-[var(--color-border)] mt-4 pt-4 flex justify-between">
                        <span class="font-semibold">Total</span>
                        <span class="font-bold text-lg" x-text="grandTotal"></span>
                    </div>

                    <a href="{{ url('/checkout') }}" class="block w-full mt-5 py-3 rounded-lg bg-[var(--color-primary)] text-white font-semibold text-center hover:bg-[var(--color-primary-hover)] transition">
                        Proceed to Checkout
                    </a>

                    <a href="{{ url('/shop') }}" class="block w-full mt-2 py-2.5 text-center text-sm font-medium text-[var(--color-primary)] hover:underline">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>