@props(['product'])

<div class="group relative bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl overflow-hidden hover:shadow-none transition">

    <div class="relative aspect-square overflow-hidden bg-[var(--color-surface-alt)]">
        <a href="{{ url('/product/' . $product->slug) }}">
            @if($product->getFirstMediaUrl('featured', 'medium'))
                <img src="{{ $product->getFirstMediaUrl('featured', 'medium') }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
            @else
                <div class="w-full h-full flex items-center justify-center text-[var(--color-ink-muted)]">
                    <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159M14.25 8.25h.008v.008h-.008V8.25zM3.75 21h16.5a1.5 1.5 0 001.5-1.5V4.5A1.5 1.5 0 0020.25 3H3.75a1.5 1.5 0 00-1.5 1.5v15a1.5 1.5 0 001.5 1.5z"/></svg>
                </div>
            @endif
        </a>

        <livewire:storefront.product-card-actions :product="$product" :key="'wishlist-'.$product->id" />

        <button
            @click="$dispatch('open-quick-view', { productId: {{ $product->id }} })"
            type="button"
            class="absolute bottom-2 left-1/2 -translate-x-1/2 px-3 py-1.5 rounded-full bg-white/95 backdrop-blur-sm text-[11px] font-semibold text-[var(--color-ink)] opacity-0 group-hover:opacity-100 transition whitespace-nowrap"
        >
            Quick View
        </button>
    </div>

    <div class="p-4 space-y-3">
        <div>
            <a href="{{ url('/product/' . $product->slug) }}">
                <h3 class="font-semibold text-sm truncate hover:text-[var(--color-primary)] transition">{{ $product->name }}</h3>
            </a>
            @if($product->short_description)
                <p class="text-xs text-[var(--color-ink-muted)] mt-1 line-clamp-2">{{ $product->short_description }}</p>
            @endif

            <div class="mt-2">
                @if($product->product_type->value === 'quote')
                    <span class="text-sm font-medium text-[var(--color-secondary)]">Custom Quote</span>
                @elseif($product->product_type->value === 'configurable')
                    <span class="text-sm font-semibold" data-price-ngn="{{ $product->base_price }}">From ₦{{ number_format($product->base_price, 2) }}</span>
                @else
                    <span class="text-sm font-semibold" data-price-ngn="{{ $product->base_price }}">₦{{ number_format($product->base_price, 2) }}</span>
                @endif
            </div>
        </div>

        <livewire:storefront.add-to-cart-button :product="$product" :key="'cta-'.$product->id" />
    </div>
</div>