<div x-data="{ qty: @entangle('quantity') }">
    <div class="flex items-center gap-3 mb-4">
        <span class="text-sm font-medium">Quantity</span>
        <div class="flex items-center border border-[var(--color-border)] overflow-hidden">
            <button @click="qty = Math.max(1, qty - 1)" type="button" class="w-9 h-9 flex items-center justify-center hover:bg-[var(--color-surface-alt)] transition">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/></svg>
            </button>
            <span class="w-10 text-center text-sm font-medium" x-text="qty"></span>
            <button @click="qty = qty + 1" type="button" class="w-9 h-9 flex items-center justify-center hover:bg-[var(--color-surface-alt)] transition">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-3">
        <button wire:click="buyNow" type="button" wire:loading.attr="disabled" wire:target="buyNow" class="py-3 border-2 border-[var(--color-brand-emerald)] text-[var(--color-brand-emerald)] font-semibold hover:bg-[var(--color-brand-emerald)] hover:text-white transition disabled:opacity-60">
            <span wire:loading.remove wire:target="buyNow">Buy Now</span>
            <span wire:loading wire:target="buyNow">...</span>
        </button>
        <button wire:click="addToCart" type="button" wire:loading.attr="disabled" wire:target="addToCart" class="py-3 bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
            <span wire:loading.remove wire:target="addToCart">Add to Cart</span>
            <span wire:loading wire:target="addToCart">Adding...</span>
        </button>
    </div>
</div>