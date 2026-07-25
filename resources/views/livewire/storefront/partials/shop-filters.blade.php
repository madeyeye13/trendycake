<div class="space-y-6">
    {{-- Search --}}
    <div>
        <label class="block text-sm font-semibold mb-2">Search</label>
        <div class="relative">
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            <input type="text" wire:model.live.debounce.400ms="search" placeholder="Search cakes..." class="w-full pl-9 pr-4 py-2.5 border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
        </div>
    </div>

    {{-- Categories --}}
    <div>
        <label class="block text-sm font-semibold mb-2">Categories</label>
        <div class="space-y-1.5">
            @foreach($this->categories as $cat)
                <button
                    wire:ignore.self
                    x-data="{ checked: {{ in_array($cat->id, $categoryIds) ? 'true' : 'false' }} }"
                    @click="checked = !checked; $wire.toggleCategory({{ $cat->id }})"
                    type="button"
                    class="w-full flex items-center gap-2.5 text-left py-1"
                >
                    <span class="w-4.5 h-4.5 border flex items-center justify-center transition shrink-0" :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface)] border-[var(--color-border)]'">
                        <svg x-show="checked" x-cloak class="w-3 h-3 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </span>
                    <span class="text-sm flex-1">{{ $cat->name }}</span>
                    <span class="text-xs text-[var(--color-ink-muted)]">{{ $cat->products_count }}</span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Price range --}}
    <div>
        <label class="block text-sm font-semibold mb-2">Price Range ({{ $this->priceBoundsDisplay['symbol'] }})</label>
        <div class="flex items-center gap-2">
            <input type="number" wire:model.live.debounce.500ms="minPrice" placeholder="Min" class="w-full px-3 py-2 border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
            <span class="text-[var(--color-ink-muted)]">–</span>
            <input type="number" wire:model.live.debounce.500ms="maxPrice" placeholder="Max" class="w-full px-3 py-2 border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
        </div>
        <p class="text-xs text-[var(--color-ink-muted)] mt-1.5">
            Range: {{ $this->priceBoundsDisplay['symbol'] }}{{ number_format($this->priceBoundsDisplay['min'], 0) }} – {{ $this->priceBoundsDisplay['symbol'] }}{{ number_format($this->priceBoundsDisplay['max'], 0) }}
        </p>
    </div>

    @if($this->activeFilterCount > 0)
        <button wire:click="clearFilters" type="button" class="text-sm font-medium text-[var(--color-primary)] hover:underline">
            Clear all filters ({{ $this->activeFilterCount }})
        </button>
    @endif
</div>