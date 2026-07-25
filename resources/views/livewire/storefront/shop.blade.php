<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold">
                @if($search)
                    Results for "{{ $search }}"
                @else
                    Shop All Cakes
                @endif
            </h1>
            <p class="text-[var(--color-ink-muted)] text-sm mt-1">{{ $this->products->total() }} product(s)</p>
        </div>

        <div class="flex items-center gap-2">
            {{-- Mobile filter trigger --}}
            <button wire:click="$set('showMobileFilters', true)" type="button" class="lg:hidden flex items-center gap-2 px-4 py-2 border border-[var(--color-border)] text-sm font-medium">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75"/></svg>
                Filters
                @if($this->activeFilterCount > 0)
                    <span class="w-5 h-5 rounded-full bg-[var(--color-primary)] text-white text-xs flex items-center justify-center">{{ $this->activeFilterCount }}</span>
                @endif
            </button>

            {{-- Sort --}}
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" type="button" class="flex items-center gap-2 px-4 py-2 border border-[var(--color-border)] text-sm font-medium">
                    <span>
                        {{ ['newest' => 'Newest', 'price_asc' => 'Price: Low to High', 'price_desc' => 'Price: High to Low', 'name_asc' => 'Name: A-Z'][$sort] }}
                    </span>
                    <svg class="w-3.5 h-3.5" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 mt-2 w-48 bg-[var(--color-surface)] border border-[var(--color-border)] z-30">
                    <button @click="open = false; $wire.set('sort', 'newest')" type="button" class="block w-full text-left px-4 py-2.5 text-sm hover:bg-[var(--color-surface-alt)] transition">Newest</button>
                    <button @click="open = false; $wire.set('sort', 'price_asc')" type="button" class="block w-full text-left px-4 py-2.5 text-sm hover:bg-[var(--color-surface-alt)] transition">Price: Low to High</button>
                    <button @click="open = false; $wire.set('sort', 'price_desc')" type="button" class="block w-full text-left px-4 py-2.5 text-sm hover:bg-[var(--color-surface-alt)] transition">Price: High to Low</button>
                    <button @click="open = false; $wire.set('sort', 'name_asc')" type="button" class="block w-full text-left px-4 py-2.5 text-sm hover:bg-[var(--color-surface-alt)] transition">Name: A-Z</button>
                </div>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-4 gap-8">
        {{-- ===== Desktop sidebar ===== --}}
        <aside class="hidden lg:block lg:col-span-1">
            @include('livewire.storefront.partials.shop-filters')
        </aside>

        {{-- ===== Product grid ===== --}}
        <div class="lg:col-span-3">
            @if($this->products->isEmpty())
                <div class="text-center py-20">
                    <svg class="w-14 h-14 mx-auto text-[var(--color-ink-muted)] mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    <p class="text-lg font-medium">No products found</p>
                    <p class="text-sm text-[var(--color-ink-muted)] mt-1">Try adjusting your filters or search term.</p>
                    @if($this->activeFilterCount > 0)
                        <button wire:click="clearFilters" type="button" class="mt-4 text-sm font-medium text-[var(--color-primary)] hover:underline">Clear all filters</button>
                    @endif
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-5">
                    @foreach($this->products as $product)
                        <x-storefront.product-card-picker :product="$product" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $this->products->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- ===== Mobile filter drawer ===== --}}
    <div x-data="{ open: @entangle('showMobileFilters') }" x-show="open" x-cloak class="fixed inset-0 z-[75] lg:hidden">
        <div x-show="open" x-transition.opacity @click="open = false; $wire.set('showMobileFilters', false)" class="absolute inset-0 bg-black/50"></div>

        <div x-show="open" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="absolute right-0 top-0 h-full w-full max-w-xs bg-[var(--color-surface)] flex flex-col">
            <div class="h-16 shrink-0 flex items-center justify-between px-5 border-b border-[var(--color-border)]">
                <h2 class="font-semibold">Filters</h2>
                <button @click="open = false; $wire.set('showMobileFilters', false)" type="button" class="p-1.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto p-5">
                @include('livewire.storefront.partials.shop-filters')
            </div>
            <div class="shrink-0 p-5 border-t border-[var(--color-border)]">
                <button @click="open = false; $wire.set('showMobileFilters', false)" type="button" class="w-full py-3 bg-[var(--color-primary)] text-white font-semibold">
                    Show {{ $this->products->total() }} Results
                </button>
            </div>
        </div>
    </div>
</div>