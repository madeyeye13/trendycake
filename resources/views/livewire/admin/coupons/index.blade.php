<div>
    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold">Coupons</h1>
            <p class="text-[var(--color-ink-muted)] text-sm mt-1">Create discount codes customers can apply at checkout.</p>
        </div>
        <button wire:click="openCreate" type="button" class="px-4 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold text-sm hover:bg-[var(--color-primary-hover)] transition flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            New Coupon
        </button>
    </div>

    <div x-data="{ dismissed: localStorage.getItem('tca_coupons_banner_dismissed') === 'true' }" x-show="!dismissed" x-cloak class="mb-5 flex items-start gap-3 p-4 rounded-xl bg-[var(--color-brand-candy-pink)]/40 border border-[var(--color-primary)]/20">
        <svg class="w-5 h-5 shrink-0 mt-0.5 text-[var(--color-brand-emerald)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
        <div class="flex-1 text-sm">
            <p class="font-semibold mb-1">How coupons work</p>
            <p class="text-[var(--color-ink-muted)]">Fixed Amount takes off a flat ₦ amount. Percentage takes off a % of the order. Minimum Order and Usage Limits are optional — leave blank for no restriction.</p>
        </div>
        <button @click="dismissed = true; localStorage.setItem('tca_coupons_banner_dismissed', 'true')" type="button" class="shrink-0 p-1 text-[var(--color-ink-muted)] hover:text-[var(--color-ink)] transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <div class="flex flex-wrap items-center gap-3 mb-4">
        <div class="relative flex-1 min-w-[200px] max-w-sm">
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search coupon code..." class="w-full pl-9 pr-4 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
        </div>

        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" type="button" class="px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-sm flex items-center gap-2">
                <span>{{ ['all' => 'All Status', 'active' => 'Active', 'inactive' => 'Inactive'][$statusFilter] }}</span>
                <svg class="w-3.5 h-3.5" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 mt-2 w-40 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg overflow-hidden z-30">
                <button @click="open = false; $wire.set('statusFilter', 'all')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">All Status</button>
                <button @click="open = false; $wire.set('statusFilter', 'active')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Active</button>
                <button @click="open = false; $wire.set('statusFilter', 'inactive')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Inactive</button>
            </div>
        </div>

        <button wire:click="$toggle('showTrashed')" type="button" class="px-3 py-2 rounded-lg border text-sm transition {{ $showTrashed ? 'bg-red-50 border-red-300 text-red-600' : 'border-[var(--color-border)] bg-[var(--color-surface)]' }}">
            {{ $showTrashed ? 'Viewing Trash' : 'View Trash' }}
        </button>
    </div>

    {{-- Desktop table --}}
    <div class="hidden md:block bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[var(--color-border)] bg-[var(--color-surface-alt)]">
                    <th class="text-left px-4 py-3 font-semibold">Code</th>
                    <th class="text-left px-4 py-3 font-semibold">Discount</th>
                    <th class="text-left px-4 py-3 font-semibold">Min. Order</th>
                    <th class="text-left px-4 py-3 font-semibold">Usage</th>
                    <th class="text-left px-4 py-3 font-semibold">Expires</th>
                    <th class="text-left px-4 py-3 font-semibold">Status</th>
                    <th class="text-right px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($this->coupons as $coupon)
                    <tr class="border-b border-[var(--color-border)] last:border-0 hover:bg-[var(--color-surface-alt)] transition">
                        <td class="px-4 py-3">
                            <span class="font-mono font-semibold">{{ $coupon->code }}</span>
                        </td>
                        <td class="px-4 py-3">
                            {{ $coupon->discount_type === 'percentage' ? $coupon->discount_value . '%' : '₦' . number_format($coupon->discount_value, 2) }}
                        </td>
                        <td class="px-4 py-3">
                            {{ $coupon->min_order_amount ? '₦' . number_format($coupon->min_order_amount, 2) : '—' }}
                        </td>
                        <td class="px-4 py-3">
                            {{ $coupon->usages_count }}{{ $coupon->usage_limit ? ' / ' . $coupon->usage_limit : '' }}
                        </td>
                        <td class="px-4 py-3">
                            {{ $coupon->expires_at?->format('M j, Y') ?? 'Never' }}
                        </td>
                        <td class="px-4 py-3">
                            @if($showTrashed)
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-600">Trashed</span>
                            @elseif($coupon->is_active)
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Active</span>
                            @else
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]">Inactive</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            @if($showTrashed)
                                <button wire:click="restore({{ $coupon->id }})" type="button" class="text-sm font-medium text-[var(--color-secondary)] hover:underline">Restore</button>
                            @else
                                <button wire:click="openEdit({{ $coupon->id }})" type="button" class="text-sm font-medium text-[var(--color-primary)] hover:underline mr-3">Edit</button>
                                <button wire:click="confirmDelete({{ $coupon->id }})" type="button" class="text-sm font-medium text-red-600 hover:underline">Delete</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-12 text-center text-[var(--color-ink-muted)]">{{ $showTrashed ? 'No trashed coupons.' : 'No coupons yet — create your first one.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile cards --}}
    <div class="md:hidden space-y-3">
        @forelse($this->coupons as $coupon)
            <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-4">
                <div class="flex items-center justify-between">
                    <span class="font-mono font-semibold">{{ $coupon->code }}</span>
                    @if($showTrashed)
                        <span class="text-xs px-2 py-0.5 rounded-full bg-red-100 text-red-600">Trashed</span>
                    @elseif($coupon->is_active)
                        <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700">Active</span>
                    @else
                        <span class="text-xs px-2 py-0.5 rounded-full bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]">Inactive</span>
                    @endif
                </div>
                <p class="text-sm text-[var(--color-ink-muted)] mt-1">
                    {{ $coupon->discount_type === 'percentage' ? $coupon->discount_value . '% off' : '₦' . number_format($coupon->discount_value, 2) . ' off' }}
                    · Used {{ $coupon->usages_count }}{{ $coupon->usage_limit ? '/' . $coupon->usage_limit : '' }}
                </p>
                <div class="flex items-center gap-4 mt-3 pt-3 border-t border-[var(--color-border)]">
                    @if($showTrashed)
                        <button wire:click="restore({{ $coupon->id }})" type="button" class="text-sm font-medium text-[var(--color-secondary)]">Restore</button>
                    @else
                        <button wire:click="openEdit({{ $coupon->id }})" type="button" class="text-sm font-medium text-[var(--color-primary)]">Edit</button>
                        <button wire:click="confirmDelete({{ $coupon->id }})" type="button" class="text-sm font-medium text-red-600">Delete</button>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-12 text-[var(--color-ink-muted)] bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl">{{ $showTrashed ? 'No trashed coupons.' : 'No coupons yet.' }}</div>
        @endforelse
    </div>

    {{-- ============ SLIDE-OVER PANEL ============ --}}
    <div x-data="{ open: @entangle('showPanel') }" x-show="open" x-cloak class="fixed inset-0 z-50">
        <div x-show="open" x-transition.opacity @click="open = false; $wire.closePanel()" class="absolute inset-0 bg-black/50"></div>

        <div x-show="open" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="absolute right-0 top-0 h-full w-full max-w-md bg-[var(--color-surface)] flex flex-col">

            <div class="h-16 shrink-0 flex items-center justify-between px-5 border-b border-[var(--color-border)]">
                <h2 class="font-semibold">{{ $editingId ? 'Edit Coupon' : 'New Coupon' }}</h2>
                <button @click="open = false; $wire.closePanel()" type="button" class="p-1.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form wire:submit="save" class="flex-1 overflow-y-auto p-5 space-y-5">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Coupon Code</label>
                    <input type="text" wire:model="code" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] font-mono uppercase focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    @error('code') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div x-data="{ open: false }">
                    <label class="block text-sm font-medium mb-1.5">Discount Type</label>
                    <div class="relative">
                        <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-left">
                            <span>{{ $discount_type === 'percentage' ? 'Percentage' : 'Fixed Amount' }}</span>
                            <svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-10">
                            <button @click="open = false; $wire.set('discount_type', 'fixed')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Fixed Amount</button>
                            <button @click="open = false; $wire.set('discount_type', 'percentage')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Percentage</button>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1.5">Discount Value {{ $discount_type === 'percentage' ? '(%)' : '(₦)' }}</label>
                    <input type="number" step="0.01" wire:model="discount_value" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    @error('discount_value') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1.5">Minimum Order Amount (₦)</label>
                    <input type="number" step="0.01" wire:model="min_order_amount" placeholder="Leave blank for no minimum" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium mb-1.5">Total Usage Limit</label>
                        <input type="number" wire:model="usage_limit" placeholder="Unlimited" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1.5">Per-Customer Limit</label>
                        <input type="number" wire:model="per_customer_limit" placeholder="Unlimited" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1.5">Expiry Date</label>
                    <input type="date" wire:model="expires_at" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    <p class="text-xs text-[var(--color-ink-muted)] mt-1">Leave blank for a coupon that never expires.</p>
                </div>

                <label class="flex items-center gap-2.5 text-sm cursor-pointer select-none" x-data="{ checked: @entangle('is_active') }">
                    <button type="button" @click="checked = !checked" class="w-5 h-5 rounded border flex items-center justify-center transition shrink-0" :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface-alt)] border-[var(--color-border)]'">
                        <svg x-show="checked" x-cloak class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </button>
                    Active
                </label>
            </form>

            <div class="shrink-0 p-5 border-t border-[var(--color-border)] flex gap-3">
                <button @click="open = false; $wire.closePanel()" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="save" wire:loading.attr="disabled" wire:target="save" type="button" class="flex-1 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
                    <span wire:loading.remove wire:target="save">{{ $editingId ? 'Save Changes' : 'Create Coupon' }}</span>
                    <span wire:loading wire:target="save">Saving...</span>
                </button>
            </div>
        </div>
    </div>

    {{-- ============ DELETE MODAL ============ --}}
    <div x-data="{ open: @entangle('showDeleteModal') }" x-show="open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <h3 class="font-semibold text-lg mb-2">Delete this coupon?</h3>
            <p class="text-sm text-[var(--color-ink-muted)]">It will be moved to trash and can be restored later.</p>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="performDelete" type="button" class="flex-1 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Delete</button>
            </div>
        </div>
    </div>
</div>