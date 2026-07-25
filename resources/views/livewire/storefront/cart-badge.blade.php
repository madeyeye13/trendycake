<div x-data="{ open: @entangle('showDrawer') }">
    <button
        id="cart-icon-anchor"
        @click="open = true; $wire.openDrawer()"
        type="button"
        class="relative p-2 rounded-lg hover:bg-[var(--color-surface-alt)] transition"
        aria-label="View cart"
    >
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.98-4.756 2.545-7.324a1.125 1.125 0 00-1.09-1.386H5.25M7.5 14.25L5.106 5.272M7.5 14.25L4.5 20.25m0 0h1.5m9-1.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm7.5 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
        </svg>
        @if($count > 0)
            <span class="absolute -top-1 -right-1 w-4.5 h-4.5 min-w-[18px] px-1 rounded-full bg-[var(--color-primary)] text-white text-[10px] font-bold flex items-center justify-center">
                {{ $count }}
            </span>
        @endif
    </button>

    {{-- Mini-cart drawer --}}
    <div x-show="open" x-cloak class="fixed inset-0 z-[75]">
        <div x-show="open" x-transition.opacity @click="open = false; $wire.closeDrawer()" class="absolute inset-0 bg-black/50"></div>

        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="absolute right-0 top-0 h-full w-full max-w-sm bg-[var(--color-surface)] flex flex-col"
        >
            <div class="h-16 shrink-0 flex items-center justify-between px-5 border-b border-[var(--color-border)]">
                <h2 class="font-semibold">Your Cart ({{ $count }})</h2>
                <button @click="open = false; $wire.closeDrawer()" type="button" class="p-1.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-5">
                @if(! $this->cart || $this->cart->items->isEmpty())
                    <div class="text-center py-16">
                        <svg class="w-12 h-12 mx-auto text-[var(--color-ink-muted)] mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.98-4.756 2.545-7.324a1.125 1.125 0 00-1.09-1.386H5.25M7.5 14.25L5.106 5.272M7.5 14.25L4.5 20.25m0 0h1.5m9-1.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm7.5 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" /></svg>
                        <p class="text-sm text-[var(--color-ink-muted)]">Your cart is empty.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($this->cart->items as $item)
                            <div class="flex gap-3" wire:key="mini-cart-item-{{ $item->id }}">
                                <div class="w-16 h-16 rounded-lg overflow-hidden bg-[var(--color-surface-alt)] shrink-0">
                                    @if($item->product->getFirstMediaUrl('featured', 'thumb'))
                                        <img src="{{ $item->product->getFirstMediaUrl('featured', 'thumb') }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium truncate">{{ $item->product->name }}</p>
                                    @if($item->selections_display)
                                        <p class="text-xs text-[var(--color-ink-muted)] truncate">
                                            {{ collect($item->selections_display)->map(fn($s) => $s['value'])->join(', ') }}
                                        </p>
                                    @endif

                                    <div
                                        wire:ignore
                                        x-data="{
                                            qty: {{ $item->quantity }},
                                            unitPrice: {{ (float) $item->unit_price_snapshot }},
                                            syncTimer: null,
                                            sync() {
                                                clearTimeout(this.syncTimer);
                                                this.syncTimer = setTimeout(() => $wire.updateQuantity({{ $item->id }}, this.qty), 500);
                                                window.dispatchEvent(new CustomEvent('cart-qty-sync', { detail: { itemId: {{ $item->id }}, qty: this.qty, unitPrice: {{ (float) $item->unit_price_snapshot }} } }));
                                            },
                                            get lineTotalDisplay() {
                                                const rate = ($store.currency.active) || { symbol: '₦', rate: 1, decimals: 2 };
                                                const converted = this.qty * this.unitPrice * rate.rate;
                                                return rate.symbol + converted.toLocaleString(undefined, { minimumFractionDigits: rate.decimals, maximumFractionDigits: rate.decimals });
                                            }
                                        }"
                                        x-on:cart-qty-sync.window="if ($event.detail.itemId === {{ $item->id }} && $event.detail.qty !== qty) { qty = $event.detail.qty }"
                                        class="flex items-center justify-between mt-1.5"
                                    >
                                        <div class="flex items-center border border-[var(--color-border)] rounded-lg overflow-hidden">
                                            <button @click="if (qty > 1) { qty--; sync() }" type="button" class="w-6 h-6 flex items-center justify-center hover:bg-[var(--color-surface-alt)] transition">
                                                <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/></svg>
                                            </button>
                                            <span class="w-6 text-center text-xs font-medium" x-text="qty"></span>
                                            <button @click="qty++; sync()" type="button" class="w-6 h-6 flex items-center justify-center hover:bg-[var(--color-surface-alt)] transition">
                                                <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                            </button>
                                        </div>
                                        <span class="text-sm font-semibold" x-text="lineTotalDisplay"></span>
                                    </div>
                                </div>
                                <button wire:click="removeItem({{ $item->id }})" type="button" class="text-[var(--color-ink-muted)] hover:text-red-600 transition shrink-0">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($this->cart && $this->cart->items->isNotEmpty())
                <div class="shrink-0 p-5 border-t border-[var(--color-border)]">
                    <div class="flex justify-between mb-4">
                        <span class="font-semibold">Subtotal</span>
                        <span class="font-bold" data-price-ngn="{{ $this->cart->total() }}">₦{{ number_format($this->cart->total(), 2) }}</span>
                    </div>
                    <a href="{{ url('/cart') }}" class="block w-full py-2.5 rounded-lg border border-[var(--color-border)] font-medium text-center hover:bg-[var(--color-surface-alt)] transition mb-2">
                        View Cart
                    </a>
                    <a href="{{ url('/checkout') }}" class="block w-full py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold text-center hover:bg-[var(--color-primary-hover)] transition">
                        Checkout
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>