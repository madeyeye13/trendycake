<div>
    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold">Weight Surcharge</h1>
            <p class="text-[var(--color-ink-muted)] text-sm mt-1">Extra delivery fee added based on total order weight.</p>
        </div>
        <button wire:click="openCreate" type="button" class="px-4 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold text-sm hover:bg-[var(--color-primary-hover)] transition flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            New Tier
        </button>
    </div>

    <div x-data="{ dismissed: localStorage.getItem('tca_weight_tiers_banner_dismissed') === 'true' }" x-show="!dismissed" x-cloak class="mb-5 flex items-start gap-3 p-4 rounded-xl bg-[var(--color-brand-candy-pink)]/40 border border-[var(--color-primary)]/20">
        <svg class="w-5 h-5 shrink-0 mt-0.5 text-[var(--color-brand-emerald)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
        <div class="flex-1 text-sm">
            <p class="font-semibold mb-1">How this works</p>
            <p class="text-[var(--color-ink-muted)]">The system adds up the weight of everything in a customer's order, then checks which tier it falls into and adds that surcharge on top of the city's base delivery fee. Leave "Max Weight" blank on your heaviest tier for "and above."</p>
        </div>
        <button @click="dismissed = true; localStorage.setItem('tca_weight_tiers_banner_dismissed', 'true')" type="button" class="shrink-0 p-1 text-[var(--color-ink-muted)] hover:text-[var(--color-ink)] transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[var(--color-border)] bg-[var(--color-surface-alt)]">
                    <th class="text-left px-4 py-3 font-semibold">Weight Range</th>
                    <th class="text-left px-4 py-3 font-semibold">Surcharge</th>
                    <th class="text-right px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($this->tiers as $tier)
                    <tr class="border-b border-[var(--color-border)] last:border-0 hover:bg-[var(--color-surface-alt)] transition">
                        <td class="px-4 py-3 font-medium">
                            {{ $tier->min_weight_kg }}kg – {{ $tier->max_weight_kg ? $tier->max_weight_kg . 'kg' : 'and above' }}
                        </td>
                        <td class="px-4 py-3">₦{{ number_format($tier->surcharge, 2) }}</td>
                        <td class="px-4 py-3 text-right">
                            <button wire:click="openEdit({{ $tier->id }})" type="button" class="text-sm font-medium text-[var(--color-primary)] hover:underline mr-3">Edit</button>
                            <button wire:click="confirmDelete({{ $tier->id }})" type="button" class="text-sm font-medium text-red-600 hover:underline">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-12 text-center text-[var(--color-ink-muted)]">No weight tiers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Slide-over panel --}}
    <div x-data="{ open: @entangle('showPanel') }" x-show="open" x-cloak class="fixed inset-0 z-50">
        <div x-show="open" x-transition.opacity @click="open = false; $wire.closePanel()" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="absolute right-0 top-0 h-full w-full max-w-sm bg-[var(--color-surface)] flex flex-col">
            <div class="h-16 shrink-0 flex items-center justify-between px-5 border-b border-[var(--color-border)]">
                <h2 class="font-semibold">{{ $editingId ? 'Edit Tier' : 'New Tier' }}</h2>
                <button @click="open = false; $wire.closePanel()" type="button" class="p-1.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto p-5 space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Min Weight (kg)</label>
                    <input type="number" step="0.1" wire:model="min_weight_kg" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    @error('min_weight_kg') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Max Weight (kg)</label>
                    <input type="number" step="0.1" wire:model="max_weight_kg" placeholder="Leave blank for 'and above'" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    @error('max_weight_kg') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Surcharge (₦)</label>
                    <input type="number" step="0.01" wire:model="surcharge" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    @error('surcharge') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="shrink-0 p-5 border-t border-[var(--color-border)] flex gap-3">
                <button @click="open = false; $wire.closePanel()" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="save" type="button" class="flex-1 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition">
                    {{ $editingId ? 'Save Changes' : 'Create Tier' }}
                </button>
            </div>
        </div>
    </div>

    {{-- Delete modal --}}
    <div x-data="{ open: @entangle('showDeleteModal') }" x-show="open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <h3 class="font-semibold text-lg mb-2">Delete this tier?</h3>
            <p class="text-sm text-[var(--color-ink-muted)]">Weight ranges without a matching tier will get no surcharge.</p>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="performDelete" type="button" class="flex-1 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Delete</button>
            </div>
        </div>
    </div>
</div>