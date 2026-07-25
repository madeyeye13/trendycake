<div
    x-data="{ open: false, loading: false }"
    x-on:open-quick-view.window="open = true; loading = true"
>
    <div x-show="open" x-cloak class="fixed inset-0 z-[80] flex items-end sm:items-center justify-center p-0 sm:p-4">
        <div x-show="open" x-transition.opacity @click="open = false; $wire.close()" class="absolute inset-0 bg-black/60"></div>

        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] w-full sm:max-w-3xl max-h-[92vh] overflow-y-auto">

            <button @click="open = false; $wire.close()" type="button" class="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-[var(--color-surface)] border border-[var(--color-border)] flex items-center justify-center hover:bg-[var(--color-surface-alt)] transition">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            {{-- Skeleton shown instantly while product data loads --}}
            <div wire:loading.flex wire:target="open" class="grid sm:grid-cols-2 gap-0 animate-pulse">
                <div class="p-5 sm:p-6">
                    <div class="aspect-square bg-[var(--color-surface-alt)]"></div>
                </div>
                <div class="p-5 sm:p-6 sm:pl-0 space-y-3">
                    <div class="h-3 w-20 bg-[var(--color-surface-alt)] rounded"></div>
                    <div class="h-6 w-48 bg-[var(--color-surface-alt)] rounded"></div>
                    <div class="h-8 w-32 bg-[var(--color-surface-alt)] rounded mt-4"></div>
                    <div class="h-20 w-full bg-[var(--color-surface-alt)] rounded mt-4"></div>
                </div>
            </div>

            {{-- Real content --}}
            <div wire:loading.remove wire:target="open">
                @if($product)
                    <div class="grid sm:grid-cols-2 gap-0">
                        {{-- ===== Image column ===== --}}
                        <div class="p-5 sm:p-6">
                            <div class="aspect-square overflow-hidden bg-[var(--color-surface-alt)]">
                                @if($activeImageUrl)
                                    <img id="quick-view-active-image" src="{{ $activeImageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-[var(--color-ink-muted)]">
                                        <svg class="w-12 h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159M14.25 8.25h.008v.008h-.008V8.25zM3.75 21h16.5a1.5 1.5 0 001.5-1.5V4.5A1.5 1.5 0 0020.25 3H3.75a1.5 1.5 0 00-1.5 1.5v15a1.5 1.5 0 001.5 1.5z"/></svg>
                                    </div>
                                @endif
                            </div>

                            @php
                                $thumbnails = collect([$product->getFirstMediaUrl('featured', 'thumb')])
                                    ->merge($product->getMedia('gallery')->sortBy('order_column')->map(fn($m) => $m->getUrl('thumb')))
                                    ->filter()
                                    ->unique()
                                    ->values();
                            @endphp

                            @if($thumbnails->count() > 1)
                                <div class="flex gap-2 mt-3 overflow-x-auto">
                                    @foreach($thumbnails as $thumbUrl)
                                        <button
                                            wire:click="setActiveImage('{{ $thumbUrl }}')"
                                            type="button"
                                            class="shrink-0 w-14 h-14 overflow-hidden border-2 transition"
                                            style="border-color: {{ $activeImageUrl === $thumbUrl ? 'var(--color-primary)' : 'transparent' }}"
                                        >
                                            <img src="{{ $thumbUrl }}" class="w-full h-full object-cover">
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- ===== Details column ===== --}}
                        <div class="p-5 sm:p-6 sm:pl-0 flex flex-col">
                            @if($product->primaryCategory->first())
                                <span class="text-xs font-medium text-[var(--color-ink-muted)] uppercase tracking-wide">{{ $product->primaryCategory->first()->name }}</span>
                            @endif

                            <h2 class="text-xl font-bold mt-1 pr-8">{{ $product->name }}</h2>

                            <p class="text-xs text-[var(--color-ink-muted)] mt-1">
                                By <span class="text-[var(--color-primary)] font-medium">Trendy Cake Affairs</span>
                            </p>

                            <div class="mt-4">
                                @if($product->product_type->value === 'quote')
                                    <span class="text-lg font-semibold text-[var(--color-secondary)]">Custom Quote</span>
                                @elseif($product->product_type->value === 'configurable')
                                    <span class="text-2xl font-bold" data-price-ngn="{{ $product->base_price }}">From ₦{{ number_format($product->base_price, 2) }}</span>
                                @else
                                    <span class="text-2xl font-bold" data-price-ngn="{{ $product->base_price }}">₦{{ number_format($product->base_price, 2) }}</span>
                                @endif
                            </div>

                            <a href="{{ url('/product/' . $product->slug) }}" class="inline-flex items-center gap-1 text-sm font-medium text-[var(--color-primary)] hover:underline mt-2 w-fit">
                                View full details
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
                            </a>

                            <div class="border-t border-[var(--color-border)] my-4"></div>

                            @if($product->short_description)
                                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">{{ $product->short_description }}</p>
                            @endif

                            <div class="mt-auto pt-5">
                                @if($product->product_type->value === 'simple')
                                    <div class="flex items-center gap-3 mb-4" x-data="{ qty: @entangle('quantity') }">
                                        <span class="text-sm font-medium">Quantity</span>
                                        <div class="flex items-center border border-[var(--color-border)] overflow-hidden">
                                            <button @click="qty = Math.max(1, qty - 1)" type="button" class="w-9 h-9 flex items-center justify-center hover:bg-[var(--color-surface-alt)] transition" aria-label="Decrease quantity">
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/></svg>
                                            </button>
                                            <span class="w-10 text-center text-sm font-medium" x-text="qty"></span>
                                            <button @click="qty = qty + 1" type="button" class="w-9 h-9 flex items-center justify-center hover:bg-[var(--color-surface-alt)] transition" aria-label="Increase quantity">
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                            </button>
                                        </div>

                                        <button
                                            x-data="{ liked: {{ $isWishlisted ? 'true' : 'false' }} }"
                                            @click="liked = !liked; $wire.toggleWishlist()"
                                            type="button"
                                            class="ml-auto w-9 h-9 border border-[var(--color-border)] flex items-center justify-center hover:bg-[var(--color-surface-alt)] transition"
                                            aria-label="Toggle wishlist"
                                        >
                                            <svg class="w-4 h-4 transition" :class="liked ? 'text-[var(--color-primary)]' : 'text-[var(--color-ink-muted)]'" :fill="liked ? 'currentColor' : 'none'" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3">
                                        <button wire:click="buyNow" type="button" wire:loading.attr="disabled" wire:target="buyNow" class="py-3 border-2 border-[var(--color-brand-emerald)] text-[var(--color-brand-emerald)] font-semibold hover:bg-[var(--color-brand-emerald)] hover:text-white transition disabled:opacity-60">
                                            <span wire:loading.remove wire:target="buyNow">Buy Now</span>
                                            <span wire:loading wire:target="buyNow">...</span>
                                        </button>
                                        <button @click="flyToCart(document.getElementById('quick-view-active-image'))" wire:click="addToCart" type="button" wire:loading.attr="disabled" wire:target="addToCart" class="py-3 bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
                                            <span wire:loading.remove wire:target="addToCart">Add to Cart</span>
                                            <span wire:loading wire:target="addToCart">Adding...</span>
                                        </button>
                                    </div>
                                @else
                                    <div class="flex items-center gap-3">
                                        <a href="{{ url('/product/' . $product->slug) }}" class="flex-1 py-3 bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition text-center">
                                            {{ $product->product_type->value === 'configurable' ? 'Customize on Product Page' : 'Request a Quote' }}
                                        </a>
                                        <button
                                            x-data="{ liked: {{ $isWishlisted ? 'true' : 'false' }} }"
                                            @click="liked = !liked; $wire.toggleWishlist()"
                                            type="button"
                                            class="w-12 h-12 border border-[var(--color-border)] flex items-center justify-center hover:bg-[var(--color-surface-alt)] transition shrink-0"
                                            aria-label="Toggle wishlist"
                                        >
                                            <svg class="w-4 h-4 transition" :class="liked ? 'text-[var(--color-primary)]' : 'text-[var(--color-ink-muted)]'" :fill="liked ? 'currentColor' : 'none'" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                            </svg>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>