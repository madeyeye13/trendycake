<div x-data>
    @if($product->product_type->value === 'simple')
        <button
            @click="flyToCart($el.closest('.group')?.querySelector('img'))"
            wire:click="addSimpleToCart"
            type="button"
            wire:loading.attr="disabled"
            wire:target="addSimpleToCart"
            class="w-full px-3 py-2 rounded-lg bg-[var(--color-primary)] text-white text-xs sm:text-sm font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60"
        >
            <span wire:loading.remove wire:target="addSimpleToCart">Add to Cart</span>
            <span wire:loading wire:target="addSimpleToCart">Adding...</span>
        </button>
    @else
        <a href="{{ url('/product/' . $product->slug) }}" class="block w-full px-3 py-2 rounded-lg bg-[var(--color-primary)] text-white text-xs sm:text-sm font-semibold hover:bg-[var(--color-primary-hover)] transition text-center">
            {{ $product->product_type->ctaLabel() }}
        </a>
    @endif
</div>