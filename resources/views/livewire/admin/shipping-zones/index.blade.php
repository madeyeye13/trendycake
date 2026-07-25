<div>
    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold">Shipping Zones</h1>
            <p class="text-[var(--color-ink-muted)] text-sm mt-1">Set delivery fees per state and city.</p>
        </div>
        <button wire:click="openAddState" type="button" class="px-4 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold text-sm hover:bg-[var(--color-primary-hover)] transition flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Add State
        </button>
    </div>

    <div class="relative mb-5 max-w-sm">
        <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search state or city..." class="w-full pl-9 pr-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
    </div>

    <div x-data="{ dismissed: localStorage.getItem('tca_shipping_banner_dismissed') === 'true' }" x-show="!dismissed" x-cloak class="mb-5 flex items-start gap-3 p-4 rounded-xl bg-[var(--color-brand-candy-pink)]/40 border border-[var(--color-primary)]/20">
        <svg class="w-5 h-5 shrink-0 mt-0.5 text-[var(--color-brand-emerald)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
        <div class="flex-1 text-sm">
            <p class="font-semibold mb-1">How shipping fees work</p>
            <p class="text-[var(--color-ink-muted)]">Each state has a fallback fee used for any city not listed. Add specific cities for more accurate pricing — a listed city always overrides its state's fallback fee.</p>
        </div>
        <button @click="dismissed = true; localStorage.setItem('tca_shipping_banner_dismissed', 'true')" type="button" class="shrink-0 p-1 text-[var(--color-ink-muted)] hover:text-[var(--color-ink)] transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <div class="space-y-2">
        @forelse($this->zones as $state => $entries)
            @php
                $stateWide = $entries->firstWhere('city', null);
                $cities = $entries->filter(fn($z) => $z->city !== null);
                $isExpanded = in_array($state, $expandedStates);
            @endphp
            <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl overflow-hidden">
                <button wire:click="toggleExpanded('{{ $state }}')" type="button" class="w-full flex items-center justify-between px-5 py-3.5 hover:bg-[var(--color-surface-alt)] transition">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-[var(--color-ink-muted)] transition-transform {{ $isExpanded ? 'rotate-90' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        <span class="font-medium">{{ $state }}</span>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]">{{ $cities->count() }} {{ $cities->count() === 1 ? 'city' : 'cities' }}</span>
                    </div>
                    @if($stateWide)
                        <span class="text-sm text-[var(--color-ink-muted)]">Fallback: ₦{{ number_format($stateWide->base_fee, 0) }}</span>
                    @endif
                </button>

                @if($isExpanded)
                    <div class="border-t border-[var(--color-border)] p-5 space-y-3">
                        @if($stateWide)
                            <div class="flex items-center gap-3 p-3 rounded-lg bg-[var(--color-surface-alt)]">
                                <span class="text-sm font-medium flex-1">Fallback fee (any unlisted city)</span>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-[var(--color-ink-muted)]">₦</span>
                                    <input
                                        type="number"
                                        value="{{ $stateWide->base_fee }}"
                                        wire:change="updateFee({{ $stateWide->id }}, $event.target.value)"
                                        class="pl-7 pr-3 py-1.5 w-32 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-sm"
                                    >
                                </div>
                            </div>
                        @endif

                        @foreach($cities as $zone)
                            <div class="flex items-center gap-3 p-3 rounded-lg border border-[var(--color-border)]" wire:key="zone-{{ $zone->id }}">
                                <span class="text-sm font-medium flex-1">{{ $zone->city }}</span>

                                <button
                                    x-data="{ active: {{ $zone->is_active ? 'true' : 'false' }} }"
                                    @click="active = !active; $wire.toggleActive({{ $zone->id }})"
                                    type="button"
                                    class="text-xs px-2 py-1 rounded-full font-medium transition"
                                    :class="active ? 'bg-green-100 text-green-700' : 'bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]'"
                                >
                                    <span x-text="active ? 'Active' : 'Inactive'"></span>
                                </button>

                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-[var(--color-ink-muted)]">₦</span>
                                    <input
                                        type="number"
                                        value="{{ $zone->base_fee }}"
                                        wire:change="updateFee({{ $zone->id }}, $event.target.value)"
                                        class="pl-7 pr-3 py-1.5 w-32 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-sm"
                                    >
                                </div>

                                <button wire:click="confirmDelete({{ $zone->id }})" type="button" class="text-red-500 hover:text-red-700 transition">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @endforeach

                        <button wire:click="openAddCity('{{ $state }}')" type="button" class="text-sm font-medium text-[var(--color-primary)] hover:underline">
                            + Add City to {{ $state }}
                        </button>
                    </div>
                @endif
            </div>
                @empty
                <div class="text-center py-12 text-[var(--color-ink-muted)] bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl">
                    No states or cities match "{{ $search }}".
                </div>
            @endforelse
        </div>

    {{-- Add City Modal --}}
    <div x-data="{ open: @entangle('showAddCityModal') }" x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <h3 class="font-semibold text-lg mb-4">Add City to {{ $addCityForState }}</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1.5">City Name</label>
                    <input type="text" wire:model="newCityName" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    @error('newCityName') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Delivery Fee (₦)</label>
                    <input type="number" wire:model="newCityFee" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    @error('newCityFee') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="saveNewCity" type="button" class="flex-1 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition">Add City</button>
            </div>
        </div>
    </div>

    {{-- Add State Modal --}}
    <div x-data="{ open: @entangle('showAddStateModal') }" x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <h3 class="font-semibold text-lg mb-4">Add State</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1.5">State Name</label>
                    <input type="text" wire:model="newStateName" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    @error('newStateName') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Fallback Fee (₦)</label>
                    <input type="number" wire:model="newStateFee" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    <p class="text-xs text-[var(--color-ink-muted)] mt-1">Used for any city in this state you haven't added individually.</p>
                    @error('newStateFee') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="saveNewState" type="button" class="flex-1 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition">Add State</button>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div x-data="{ open: @entangle('showDeleteModal') }" x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <h3 class="font-semibold text-lg mb-2">Remove this city?</h3>
            <p class="text-sm text-[var(--color-ink-muted)]">Orders to this city will use the state's fallback fee instead.</p>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="performDelete" type="button" class="flex-1 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Remove</button>
            </div>
        </div>
    </div>
</div>