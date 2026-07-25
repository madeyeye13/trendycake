<div>
    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold">Products</h1>
            <p class="text-[var(--color-ink-muted)] text-sm mt-1">Manage everything you sell — simple items, customizable cakes, and quote-based orders.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="px-4 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold text-sm hover:bg-[var(--color-primary-hover)] transition flex items-center gap-2">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            New Product
        </a>
    </div>

    {{-- Info banner --}}
    <div x-data="{ dismissed: localStorage.getItem('tca_products_banner_dismissed') === 'true' }" x-show="!dismissed" x-cloak class="mb-5 flex items-start gap-3 p-4 rounded-xl bg-[var(--color-brand-candy-pink)]/40 border border-[var(--color-primary)]/20">
        <svg class="w-5 h-5 shrink-0 mt-0.5 text-[var(--color-brand-emerald)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
        <div class="flex-1 text-sm text-[var(--color-ink)]">
            <p class="font-semibold mb-1">Three types of products</p>
            <p class="text-[var(--color-ink-muted)]">
                <strong>Simple</strong> — ready-made items like cookies or drinks, just choose quantity.
                <strong>Configurable</strong> — customizable cakes where the customer picks size, flavor, etc.
                <strong>Quote</strong> — big custom orders (weddings, corporate) with no fixed price; you send a quote after they submit details.
            </p>
        </div>
        <button @click="dismissed = true; localStorage.setItem('tca_products_banner_dismissed', 'true')" type="button" class="shrink-0 p-1 text-[var(--color-ink-muted)] hover:text-[var(--color-ink)] transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <div class="relative flex-1 min-w-[200px] max-w-sm">
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search products..." class="w-full pl-9 pr-4 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
        </div>

        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" type="button" class="px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-sm flex items-center gap-2">
                <span>{{ $categoryFilter ? $this->categories->firstWhere('id', $categoryFilter)?->name : 'All Categories' }}</span>
                <svg class="w-3.5 h-3.5" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 mt-2 w-48 max-h-64 overflow-y-auto bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-30">
                <button @click="open = false; $wire.set('categoryFilter', null)" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">All Categories</button>
                @foreach($this->categories as $cat)
                    <button @click="open = false; $wire.set('categoryFilter', {{ $cat->id }})" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">{{ $cat->name }}</button>
                @endforeach
            </div>
        </div>

        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" type="button" class="px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-sm flex items-center gap-2">
                <span>{{ $typeFilter ? ucfirst($typeFilter) : 'All Types' }}</span>
                <svg class="w-3.5 h-3.5" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 mt-2 w-40 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg overflow-hidden z-30">
                <button @click="open = false; $wire.set('typeFilter', null)" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">All Types</button>
                <button @click="open = false; $wire.set('typeFilter', 'simple')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Simple</button>
                <button @click="open = false; $wire.set('typeFilter', 'configurable')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Configurable</button>
                <button @click="open = false; $wire.set('typeFilter', 'quote')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Quote</button>
            </div>
        </div>

        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" type="button" class="px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-sm flex items-center gap-2">
                <span>{{ ['all' => 'All Status', 'draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'][$statusFilter] }}</span>
                <svg class="w-3.5 h-3.5" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 mt-2 w-36 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg overflow-hidden z-30">
                <button @click="open = false; $wire.set('statusFilter', 'all')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">All Status</button>
                <button @click="open = false; $wire.set('statusFilter', 'draft')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Draft</button>
                <button @click="open = false; $wire.set('statusFilter', 'published')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Published</button>
                <button @click="open = false; $wire.set('statusFilter', 'archived')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Archived</button>
            </div>
        </div>

        <button wire:click="$toggle('showTrashed')" type="button" class="px-3 py-2 rounded-lg border text-sm transition {{ $showTrashed ? 'bg-red-50 border-red-300 text-red-600' : 'border-[var(--color-border)] bg-[var(--color-surface)]' }}">
            {{ $showTrashed ? 'Viewing Trash' : 'View Trash' }}
        </button>

        @if(count($selected) > 0)
            <button wire:click="confirmBulkDelete" type="button" class="px-3 py-2 rounded-lg bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition">
                Delete Selected ({{ count($selected) }})
            </button>
        @endif
    </div>

    {{-- Desktop table --}}
    <div class="hidden md:block bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[var(--color-border)] bg-[var(--color-surface-alt)]">
                    <th class="w-10 px-4 py-3"></th>
                    <th class="text-left px-4 py-3 font-semibold">Product</th>
                    <th class="text-left px-4 py-3 font-semibold">Type</th>
                    <th class="text-left px-4 py-3 font-semibold">Price</th>
                    <th class="text-left px-4 py-3 font-semibold">Status</th>
                    <th class="text-right px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($this->products as $product)
                    <tr class="border-b border-[var(--color-border)] last:border-0 hover:bg-[var(--color-surface-alt)] transition">
                        <td class="px-4 py-3">
                            @unless($showTrashed)
                                <button
                                    x-data="{ checked: {{ in_array($product->id, $selected) ? 'true' : 'false' }} }"
                                    @click="checked = !checked; $wire.toggleSelect({{ $product->id }})"
                                    type="button"
                                    class="w-5 h-5 rounded border flex items-center justify-center transition"
                                    :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface)] border-[var(--color-border)]'"
                                >
                                    <svg x-show="checked" x-cloak class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                </button>
                            @endunless
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-[var(--color-surface-alt)] overflow-hidden shrink-0 flex items-center justify-center">
                                    @if($product->getFirstMediaUrl('featured', 'thumb'))
                                        <img src="{{ $product->getFirstMediaUrl('featured', 'thumb') }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159M14.25 8.25h.008v.008h-.008V8.25zM3.75 21h16.5a1.5 1.5 0 001.5-1.5V4.5A1.5 1.5 0 0020.25 3H3.75a1.5 1.5 0 00-1.5 1.5v15a1.5 1.5 0 001.5 1.5z"/></svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="font-medium truncate">{{ $product->name }}</p>
                                    <p class="text-xs text-[var(--color-ink-muted)] truncate">
                                        {{ $product->categories->pluck('name')->join(', ') ?: 'No category' }}
                                    </p>
                                </div>
                                @if($product->is_featured)
                                    <span class="text-xs px-1.5 py-0.5 rounded bg-amber-100 text-amber-700 shrink-0">★ Featured</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-[var(--color-surface-alt)]">{{ $product->product_type->label() }}</span>
                        </td>
                        <td class="px-4 py-3">
                            {{ $product->base_price ? '₦' . number_format($product->base_price, 2) : '—' }}
                        </td>
                        <td class="px-4 py-3">
                            @if($showTrashed)
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-600">Trashed</span>
                            @else
                                @php
                                    $statusColors = ['draft' => 'bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]', 'published' => 'bg-green-100 text-green-700', 'archived' => 'bg-amber-100 text-amber-700'];
                                @endphp
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium {{ $statusColors[$product->status->value] }}">{{ $product->status->label() }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            @if($showTrashed)
                                <button wire:click="restore({{ $product->id }})" type="button" class="text-sm font-medium text-[var(--color-secondary)] hover:underline mr-3">Restore</button>
                                <button wire:click="confirmForceDelete({{ $product->id }})" type="button" class="text-sm font-medium text-red-600 hover:underline">Delete Forever</button>
                            @else
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="text-sm font-medium text-[var(--color-primary)] hover:underline mr-3">Edit</a>
                                <button wire:click="confirmDelete({{ $product->id }})" type="button" class="text-sm font-medium text-red-600 hover:underline">Delete</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12">
                            <div class="text-center max-w-md mx-auto">
                                <svg class="w-10 h-10 mx-auto text-[var(--color-ink-muted)] mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/></svg>
                                <p class="font-medium">{{ $showTrashed ? 'No trashed products.' : 'No products yet' }}</p>
                                @unless($showTrashed)
                                    <p class="text-sm text-[var(--color-ink-muted)] mt-1">Create your first product — start simple with a ready-made item, or build a fully customizable cake.</p>
                                @endunless
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile cards --}}
    <div class="md:hidden space-y-3">
        @forelse($this->products as $product)
            <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <div class="w-12 h-12 rounded-lg bg-[var(--color-surface-alt)] overflow-hidden shrink-0 flex items-center justify-center">
                        @if($product->getFirstMediaUrl('featured', 'thumb'))
                            <img src="{{ $product->getFirstMediaUrl('featured', 'thumb') }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium truncate">{{ $product->name }}</p>
                        <p class="text-xs text-[var(--color-ink-muted)]">{{ $product->base_price ? '₦' . number_format($product->base_price, 2) : '—' }}</p>
                        <div class="flex items-center gap-2 mt-1.5 flex-wrap">
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs bg-[var(--color-surface-alt)]">{{ $product->product_type->label() }}</span>
                            @if($showTrashed)
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs bg-red-100 text-red-600">Trashed</span>
                            @else
                                @php $statusColors = ['draft' => 'bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]', 'published' => 'bg-green-100 text-green-700', 'archived' => 'bg-amber-100 text-amber-700']; @endphp
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs {{ $statusColors[$product->status->value] }}">{{ $product->status->label() }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-4 mt-3 pt-3 border-t border-[var(--color-border)]">
                    @if($showTrashed)
                        <button wire:click="restore({{ $product->id }})" type="button" class="text-sm font-medium text-[var(--color-secondary)]">Restore</button>
                        <button wire:click="confirmForceDelete({{ $product->id }})" type="button" class="text-sm font-medium text-red-600">Delete Forever</button>
                    @else
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="text-sm font-medium text-[var(--color-primary)]">Edit</a>
                        <button wire:click="confirmDelete({{ $product->id }})" type="button" class="text-sm font-medium text-red-600">Delete</button>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-10 px-4 text-[var(--color-ink-muted)] bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl">
                <p class="font-medium text-[var(--color-ink)]">{{ $showTrashed ? 'No trashed products.' : 'No products yet' }}</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $this->products->links() }}
    </div>

    {{-- Delete modal --}}
    <div x-data="{ open: @entangle('showDeleteModal') }" x-show="open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <div class="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-semibold text-lg mb-2">{{ $isBulkDelete ? 'Delete selected products?' : 'Delete this product?' }}</h3>
            <p class="text-sm text-[var(--color-ink-muted)]">{{ $isBulkDelete ? 'They' : 'It' }} will be moved to trash and can be restored later.</p>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="performDelete" type="button" class="flex-1 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Delete</button>
            </div>
        </div>
    </div>

    {{-- Force delete modal --}}
    <div x-data="{ open: @entangle('showForceDeleteModal') }" x-show="open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <h3 class="font-semibold text-lg mb-2">Permanently delete this product?</h3>
            <p class="text-sm text-[var(--color-ink-muted)]">This cannot be undone, including all images and data.</p>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="performForceDelete" type="button" class="flex-1 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Delete Forever</button>
            </div>
        </div>
    </div>
</div>