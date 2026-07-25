<div>
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.products.index') }}" wire:navigate class="p-2 rounded-lg hover:bg-[var(--color-surface-alt)] transition">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold">{{ $product->exists ? 'Edit Product' : 'New Product' }}</h1>
            @if($product->exists)
                <p class="text-[var(--color-ink-muted)] text-sm mt-0.5">{{ $product->name }}</p>
            @endif
        </div>
    </div>

    <form wire:submit="save">
        <div x-data="{ tab: '{{ $activeTab }}' }" class="contents">

            {{-- Tabs — pure Alpine, no server round-trip --}}
            <div class="flex items-center gap-1 border-b border-[var(--color-border)] mb-6 overflow-x-auto">
                <button @click="tab = 'basic'" type="button" class="px-4 py-2.5 text-sm font-medium border-b-2 transition shrink-0" :class="tab === 'basic' ? 'border-[var(--color-primary)] text-[var(--color-primary)]' : 'border-transparent text-[var(--color-ink-muted)] hover:text-[var(--color-ink)]'">
                    Basic Info
                </button>
                <button @click="tab = 'media'" type="button" class="px-4 py-2.5 text-sm font-medium border-b-2 transition shrink-0" :class="tab === 'media' ? 'border-[var(--color-primary)] text-[var(--color-primary)]' : 'border-transparent text-[var(--color-ink-muted)] hover:text-[var(--color-ink)]'">
                    Images
                </button>

                @if($product->exists)
                    <button @click="tab = 'options'" type="button" class="px-4 py-2.5 text-sm font-medium border-b-2 transition shrink-0" :class="tab === 'options' ? 'border-[var(--color-primary)] text-[var(--color-primary)]' : 'border-transparent text-[var(--color-ink-muted)] hover:text-[var(--color-ink)]'">
                        Options
                    </button>
                    <button @click="tab = 'pricing'" type="button" class="px-4 py-2.5 text-sm font-medium border-b-2 transition shrink-0" :class="tab === 'pricing' ? 'border-[var(--color-primary)] text-[var(--color-primary)]' : 'border-transparent text-[var(--color-ink-muted)] hover:text-[var(--color-ink)]'">
                        Pricing Rules
                    </button>
                    <button @click="tab = 'variants'" type="button" class="px-4 py-2.5 text-sm font-medium border-b-2 transition shrink-0" :class="tab === 'variants' ? 'border-[var(--color-primary)] text-[var(--color-primary)]' : 'border-transparent text-[var(--color-ink-muted)] hover:text-[var(--color-ink)]'">
                        Variants
                    </button>
                @else
                    <span class="px-4 py-2.5 text-sm font-medium text-[var(--color-ink-muted)]/40 cursor-not-allowed shrink-0" title="Save the product first">Options</span>
                    <span class="px-4 py-2.5 text-sm font-medium text-[var(--color-ink-muted)]/40 cursor-not-allowed shrink-0" title="Save the product first">Pricing Rules</span>
                    <span class="px-4 py-2.5 text-sm font-medium text-[var(--color-ink-muted)]/40 cursor-not-allowed shrink-0" title="Save the product first">Variants</span>
                @endif

                <button @click="tab = 'seo'" type="button" class="px-4 py-2.5 text-sm font-medium border-b-2 transition shrink-0" :class="tab === 'seo' ? 'border-[var(--color-primary)] text-[var(--color-primary)]' : 'border-transparent text-[var(--color-ink-muted)] hover:text-[var(--color-ink)]'">
                    SEO
                </button>
            </div>

            {{-- ============ BASIC INFO TAB ============ --}}
            <div x-show="tab === 'basic'" x-cloak class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 space-y-5">
                    @if(! $product->exists)
                        <div class="flex items-start gap-3 p-4 rounded-xl bg-[var(--color-brand-candy-pink)]/40 border border-[var(--color-primary)]/20">
                            <svg class="w-5 h-5 shrink-0 mt-0.5 text-[var(--color-brand-emerald)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                            <p class="text-sm text-[var(--color-ink-muted)]">Save this product first to unlock Options, Pricing Rules, and Variants.</p>
                        </div>
                    @endif

                    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5 space-y-5">
                        <div>
                            <label class="block text-sm font-medium mb-1.5">Product Name</label>
                            <input type="text" wire:model.live="name" placeholder="e.g. Custom Birthday Cake" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                            @error('name') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1.5">Slug</label>
                            <input type="text" wire:model="slug" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1.5">Short Description</label>
                            <input type="text" wire:model="short_description" placeholder="One line shown on product listings" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1.5">Full Description</label>
                            <textarea wire:model="description" rows="6" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition"></textarea>
                        </div>
                    </div>

                    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5">
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-sm font-medium">Categories</label>
                            <button wire:click="openCategoryModal" type="button" class="text-sm font-medium text-[var(--color-primary)] hover:underline flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                New Category
                            </button>
                        </div>
                        <p class="text-xs text-[var(--color-ink-muted)] mb-3">Check all that apply. Click the star to mark the primary category.</p>
                        <div class="border border-[var(--color-border)] rounded-lg divide-y divide-[var(--color-border)] max-h-72 overflow-y-auto">
                            @forelse($this->categoryOptions as $cat)
                                <div class="flex items-center gap-3 px-4 py-2.5" style="padding-left: {{ 16 + $cat->depth * 20 }}px">
                                    <button
                                        x-data="{ checked: {{ in_array($cat->id, $selectedCategoryIds) ? 'true' : 'false' }} }"
                                        @click="checked = !checked; $wire.toggleCategory({{ $cat->id }})"
                                        type="button"
                                        class="w-5 h-5 rounded border flex items-center justify-center transition shrink-0"
                                        :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface)] border-[var(--color-border)]'"
                                    >
                                        <svg x-show="checked" x-cloak class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    </button>
                                    <span class="text-sm flex-1">{{ $cat->name }}</span>
                                    @if(in_array($cat->id, $selectedCategoryIds))
                                        <button wire:click="setPrimaryCategory({{ $cat->id }})" type="button" class="shrink-0" title="Set as primary category">
                                            <svg class="w-4 h-4 {{ $primaryCategoryId === $cat->id ? 'text-amber-500' : 'text-[var(--color-ink-muted)]' }}" viewBox="0 0 24 24" fill="{{ $primaryCategoryId === $cat->id ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.562.562 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>
                                        </button>
                                    @endif
                                </div>
                            @empty
                                <p class="px-4 py-6 text-sm text-center text-[var(--color-ink-muted)]">No categories yet — click "New Category" above to create one.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="space-y-5">
                    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5 space-y-5">
                        <p class="text-xs font-semibold uppercase tracking-wide text-[var(--color-ink-muted)]">Type & Pricing</p>

                        <div x-data="{ open: false }">
                            <label class="block text-sm font-medium mb-1.5">Product Type</label>
                            <div class="relative">
                                <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-left">
                                    <span>{{ ucfirst($product_type) }}</span>
                                    <svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                                <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-10">
                                    <button @click="open = false; $wire.set('product_type', 'simple')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Simple</button>
                                    <button @click="open = false; $wire.set('product_type', 'configurable')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Configurable</button>
                                    <button @click="open = false; $wire.set('product_type', 'quote')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Quote</button>
                                </div>
                            </div>
                            <p class="text-xs text-[var(--color-ink-muted)] mt-1.5">
                                @switch($product_type)
                                    @case('simple') Ready-made item — customer just picks quantity. @break
                                    @case('configurable') Customer customizes with options before adding to cart. @break
                                    @case('quote') No fixed price — you send a quote after they submit details. @break
                                @endswitch
                            </p>
                        </div>

                        @if($product_type !== 'quote')
                            <div>
                                <label class="block text-sm font-medium mb-1.5">{{ $product_type === 'configurable' ? 'Starting Price' : 'Price' }} (₦)</label>
                                <input type="number" step="0.01" wire:model="base_price" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                                @error('base_price') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                            </div>
                        @endif

                        @if($product_type === 'simple')
                            <div x-data="{ open: false }">
                                <label class="block text-sm font-medium mb-1.5">Inventory Mode</label>
                                <div class="relative">
                                    <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-left">
                                        <span class="text-sm">{{ $inventory_mode === 'tracked' ? 'Track Inventory' : 'Unlimited' }}</span>
                                        <svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </button>
                                    <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-10">
                                        <button @click="open = false; $wire.set('inventory_mode', 'unlimited')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Unlimited / Made-to-order</button>
                                        <button @click="open = false; $wire.set('inventory_mode', 'tracked')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Track Inventory</button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5 space-y-5">
                        <p class="text-xs font-semibold uppercase tracking-wide text-[var(--color-ink-muted)]">Visibility</p>

                        <div x-data="{ open: false }">
                            <label class="block text-sm font-medium mb-1.5">Status</label>
                            <div class="relative">
                                <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-left">
                                    <span>{{ ucfirst($status) }}</span>
                                    <svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                                <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-10">
                                    <button @click="open = false; $wire.set('status', 'draft')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Draft</button>
                                    <button @click="open = false; $wire.set('status', 'published')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Published</button>
                                    <button @click="open = false; $wire.set('status', 'archived')" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Archived</button>
                                </div>
                            </div>
                            <p class="text-xs text-[var(--color-ink-muted)] mt-1.5">
                                @switch($status)
                                    @case('draft') Hidden from the storefront while you set it up. @break
                                    @case('published') Live and visible to customers. @break
                                    @case('archived') Hidden but kept for records. @break
                                @endswitch
                            </p>
                        </div>

                        <label class="flex items-center gap-2.5 text-sm cursor-pointer select-none" x-data="{ checked: @entangle('is_featured') }">
                            <button type="button" @click="checked = !checked" class="w-5 h-5 rounded border flex items-center justify-center transition shrink-0" :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface-alt)] border-[var(--color-border)]'">
                                <svg x-show="checked" x-cloak class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            </button>
                            Feature on homepage
                        </label>
                    </div>

                    @if($product->exists)
                        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5 space-y-2">
                            <p class="text-xs font-semibold uppercase tracking-wide text-[var(--color-ink-muted)]">Info</p>
                            <p class="text-xs text-[var(--color-ink-muted)]">Created {{ $product->created_at->format('M j, Y') }}</p>
                            <p class="text-xs text-[var(--color-ink-muted)]">Last updated {{ $product->updated_at->diffForHumans() }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ============ MEDIA TAB ============ --}}
            <div x-show="tab === 'media'" x-cloak>
                @if(! $product->exists)
                    <p class="text-sm text-[var(--color-ink-muted)]">Save the product first, then come back here to add images.</p>
                @else
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5">
                            <label class="block text-sm font-medium mb-1.5">Featured Image</label>
                            <p class="text-xs text-[var(--color-ink-muted)] mb-2">Shown on product listings and as the main image.</p>

                            <div
                                x-data="{ progress: 0 }"
                                x-on:livewire-upload-progress="progress = $event.detail.progress"
                                class="border-2 border-dashed border-[var(--color-border)] rounded-lg p-4 relative"
                            >
                                @if($featuredUpload)
                                    <img src="{{ $featuredUpload->temporaryUrl() }}" class="w-full aspect-square object-cover rounded-lg">
                                @elseif($product->getFirstMediaUrl('featured', 'medium'))
                                    <img src="{{ $product->getFirstMediaUrl('featured', 'medium') }}" class="w-full aspect-square object-cover rounded-lg">
                                @else
                                    <label class="flex flex-col items-center justify-center gap-2 py-12 cursor-pointer text-[var(--color-ink-muted)]">
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l-3.75 3.75M12 9.75l3.75 3.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span class="text-sm">Click to upload featured image</span>
                                        <input type="file" wire:model="featuredUpload" class="hidden" accept="image/*">
                                    </label>
                                @endif

                                <div wire:loading wire:target="featuredUpload" class="absolute inset-0 bg-[var(--color-surface)]/90 rounded-lg flex flex-col items-center justify-center gap-3 px-6">
                                    <p class="text-sm font-medium text-[var(--color-ink)]">Uploading image...</p>
                                    <div class="w-full max-w-[200px] h-2 rounded-full bg-[var(--color-surface-alt)] overflow-hidden">
                                        <div class="h-full bg-[var(--color-primary)] transition-all duration-150" :style="`width: ${progress}%`"></div>
                                    </div>
                                    <p class="text-xs text-[var(--color-ink-muted)]" x-text="`${progress}%`"></p>
                                </div>
                            </div>

                            @if($featuredUpload)
                                <button wire:click="saveFeaturedImage" type="button" wire:loading.attr="disabled" wire:target="saveFeaturedImage" class="mt-2 text-sm font-medium text-[var(--color-primary)]">
                                    <span wire:loading.remove wire:target="saveFeaturedImage">Save to apply</span>
                                    <span wire:loading wire:target="saveFeaturedImage">Applying...</span>
                                </button>
                            @endif
                            <p class="text-xs text-[var(--color-ink-muted)] mt-3">Choosing from Media Library coming soon — for now, upload directly from your device.</p>
                        </div>

                        <div class="lg:col-span-2 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5">
                            <label class="block text-sm font-medium mb-1.5">Gallery Images</label>
                            <p class="text-xs text-[var(--color-ink-muted)] mb-3">Additional photos shown on the product detail page.</p>

                            <div class="grid grid-cols-3 sm:grid-cols-4 gap-3 mb-3">
                                @foreach($product->getMedia('gallery')->sortBy('order_column') as $media)
                                    <div class="relative group aspect-square rounded-lg overflow-hidden border border-[var(--color-border)]">
                                        <img src="{{ $media->getUrl('thumb') }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-1">
                                            <button wire:click="moveGalleryImage({{ $media->id }}, 'up')" type="button" class="p-1.5 rounded-full bg-white/90"><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"/></svg></button>
                                            <button wire:click="moveGalleryImage({{ $media->id }}, 'down')" type="button" class="p-1.5 rounded-full bg-white/90"><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg></button>
                                            <button wire:click="confirmDeleteImage({{ $media->id }})" type="button" class="p-1.5 rounded-full bg-red-500 text-white"><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                        </div>
                                    </div>
                                @endforeach

                                <div
                                    x-data="{ progress: 0 }"
                                    x-on:livewire-upload-progress="progress = $event.detail.progress"
                                    class="relative aspect-square"
                                >
                                    <label class="aspect-square rounded-lg border-2 border-dashed border-[var(--color-border)] flex flex-col items-center justify-center gap-1 cursor-pointer text-[var(--color-ink-muted)] hover:bg-[var(--color-surface-alt)] transition">
                                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                        <span class="text-xs">Add photo</span>
                                        <input type="file" wire:model="galleryUploads" multiple class="hidden" accept="image/*">
                                    </label>

                                    <div wire:loading wire:target="galleryUploads" class="absolute inset-0 bg-[var(--color-surface)]/90 rounded-lg flex flex-col items-center justify-center gap-2 px-2">
                                        <div class="w-full h-1.5 rounded-full bg-[var(--color-surface-alt)] overflow-hidden">
                                            <div class="h-full bg-[var(--color-primary)] transition-all duration-150" :style="`width: ${progress}%`"></div>
                                        </div>
                                        <p class="text-[10px] text-[var(--color-ink-muted)]" x-text="`${progress}%`"></p>
                                    </div>
                                </div>
                            </div>

                            @if(count($galleryUploads) > 0)
                                <button wire:click="saveGalleryImages" type="button" wire:loading.attr="disabled" wire:target="saveGalleryImages" class="text-sm font-medium text-[var(--color-primary)]">
                                    <span wire:loading.remove wire:target="saveGalleryImages">Save to upload {{ count($galleryUploads) }} new image(s)</span>
                                    <span wire:loading wire:target="saveGalleryImages">Uploading...</span>
                                </button>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            @if($product->exists)
                {{-- ============ OPTIONS TAB ============ --}}
                <div x-show="tab === 'options'" x-cloak>
                    <div x-data="{ dismissed: localStorage.getItem('tca_product_options_banner_dismissed') === 'true' }" x-show="!dismissed" x-cloak class="mb-5 flex items-start gap-3 p-4 rounded-xl bg-[var(--color-brand-candy-pink)]/40 border border-[var(--color-primary)]/20">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-[var(--color-brand-emerald)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                        <div class="flex-1 text-sm">
                            <p class="font-semibold mb-1">Attach Option Groups to this product</p>
                            <p class="text-[var(--color-ink-muted)]">Attach groups like Size or Flavor here, then set the price for each choice — specific to this product.</p>
                        </div>
                        <button @click="dismissed = true; localStorage.setItem('tca_product_options_banner_dismissed', 'true')" type="button" class="shrink-0 p-1 text-[var(--color-ink-muted)] hover:text-[var(--color-ink)] transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="flex justify-end mb-4">
                        <button wire:click="openAttachGroupModal" type="button" class="px-4 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold text-sm hover:bg-[var(--color-primary-hover)] transition flex items-center gap-2">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            Attach Option Group
                        </button>
                    </div>

                    <div class="space-y-3">
                        @forelse($this->attachedOptionGroups as $pog)
                            @php $isExpanded = in_array($pog->id, $expandedGroups); @endphp
                            <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl overflow-hidden">
                                <button wire:click="toggleGroupExpanded({{ $pog->id }})" type="button" class="w-full flex items-center justify-between px-5 py-4 hover:bg-[var(--color-surface-alt)] transition">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 text-[var(--color-ink-muted)] transition-transform {{ $isExpanded ? 'rotate-90' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                        <span class="font-medium">{{ $pog->optionGroup->name }}</span>
                                        <span class="text-xs px-2 py-0.5 rounded-full bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]">{{ $pog->optionValues->count() }} values</span>
                                        @if($pog->isRequired())
                                            <span class="text-xs px-2 py-0.5 rounded-full bg-[var(--color-primary)]/10 text-[var(--color-primary)]">Required</span>
                                        @endif
                                    </div>
                                    <span wire:click.stop="confirmDetachGroup({{ $pog->id }})" class="text-sm font-medium text-red-600 hover:underline">Detach</span>
                                </button>

                                @if($isExpanded)
                                    <div class="border-t border-[var(--color-border)] p-5 space-y-5">
                                        <div class="bg-[var(--color-surface-alt)] rounded-lg p-4">
                                            @if($editingOverrideGroupId === $pog->id)
                                                <div class="grid sm:grid-cols-3 gap-3">
                                                    <div x-data="{ open: false }">
                                                        <label class="block text-xs font-medium mb-1">Required?</label>
                                                        <div class="relative">
                                                            <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-left text-sm">
                                                                <span>{{ $override_is_required === null ? 'Use group default' : ($override_is_required ? 'Required' : 'Optional') }}</span>
                                                                <svg class="w-3.5 h-3.5 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                            </button>
                                                            <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-10">
                                                                <button @click="open = false; $wire.set('override_is_required', null)" type="button" class="block w-full text-left px-3 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Use group default</button>
                                                                <button @click="open = false; $wire.set('override_is_required', true)" type="button" class="block w-full text-left px-3 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Required</button>
                                                                <button @click="open = false; $wire.set('override_is_required', false)" type="button" class="block w-full text-left px-3 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">Optional</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium mb-1">Min Selections</label>
                                                        <input type="number" wire:model="override_min_selections" min="0" class="w-full px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-sm">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-medium mb-1">Max Selections</label>
                                                        <input type="number" wire:model="override_max_selections" min="0" class="w-full px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-sm">
                                                    </div>
                                                </div>
                                                <div class="flex gap-2 mt-3">
                                                    <button wire:click="saveOverrides" type="button" class="px-3 py-1.5 rounded-lg bg-[var(--color-primary)] text-white text-sm font-medium">Save</button>
                                                    <button wire:click="$set('editingOverrideGroupId', null)" type="button" class="px-3 py-1.5 rounded-lg border border-[var(--color-border)] text-sm">Cancel</button>
                                                </div>
                                            @else
                                                <div class="flex items-center justify-between">
                                                    <p class="text-xs text-[var(--color-ink-muted)]">
                                                        {{ $pog->is_required_override === null ? 'Using group default for required/optional' : ($pog->is_required_override ? 'Required for this product' : 'Optional for this product') }}
                                                    </p>
                                                    <button wire:click="startEditOverrides({{ $pog->id }})" type="button" class="text-sm font-medium text-[var(--color-primary)]">Edit Settings</button>
                                                </div>
                                            @endif
                                        </div>

                                        <div>
                                            <div class="flex items-center justify-between mb-2">
                                                <p class="text-xs font-semibold uppercase tracking-wide text-[var(--color-ink-muted)]">Pricing per Value</p>
                                                <button wire:click="syncNewValues({{ $pog->id }})" type="button" class="text-xs font-medium text-[var(--color-secondary)] hover:underline">Sync New Values</button>
                                            </div>

                                            <div class="space-y-2">
                                                @foreach($pog->optionValues as $pov)
                                                    <div class="grid grid-cols-12 gap-2 items-center p-3 rounded-lg border border-[var(--color-border)]" wire:key="pov-row-{{ $pov->id }}">
                                                        <div class="col-span-12 sm:col-span-3 font-medium text-sm">{{ $pov->optionValue->name }}</div>

                                                        <div class="col-span-6 sm:col-span-3" x-data="{ open: false }">
                                                            <div class="relative">
                                                                <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-3 py-1.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-left text-xs">
                                                                    <span>{{ \App\Enums\PriceRuleType::from($valuePricing[$pov->id]['price_type'] ?? 'no_charge')->label() }}</span>
                                                                    <svg class="w-3 h-3 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                                </button>
                                                                <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-20 max-h-48 overflow-y-auto">
                                                                    @foreach(\App\Enums\PriceRuleType::cases() as $type)
                                                                        <button @click="open = false; $wire.set('valuePricing.{{ $pov->id }}.price_type', '{{ $type->value }}')" type="button" class="block w-full text-left px-3 py-2 text-xs hover:bg-[var(--color-surface-alt)] transition">{{ $type->label() }}</button>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-span-6 sm:col-span-2">
                                                            <input type="number" step="0.01" wire:model="valuePricing.{{ $pov->id }}.price_amount" placeholder="Amount" class="w-full px-3 py-1.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-xs">
                                                        </div>

                                                        <div class="col-span-6 sm:col-span-2 flex items-center justify-center">
                                                            <button wire:click="setDefaultValue({{ $pov->id }}, {{ $pog->id }})" type="button" class="text-xs px-2 py-1 rounded-full font-medium transition {{ ($valuePricing[$pov->id]['is_default'] ?? false) ? 'bg-amber-100 text-amber-700' : 'bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]' }}">
                                                                {{ ($valuePricing[$pov->id]['is_default'] ?? false) ? '★ Default' : 'Set Default' }}
                                                            </button>
                                                        </div>

                                                        <div class="col-span-6 sm:col-span-2 flex items-center justify-center">
                                                            <button
                                                                x-data="{ active: {{ ($valuePricing[$pov->id]['is_active'] ?? true) ? 'true' : 'false' }} }"
                                                                @click="active = !active; $wire.set('valuePricing.{{ $pov->id }}.is_active', active)"
                                                                type="button"
                                                                class="text-xs px-2 py-1 rounded-full font-medium transition"
                                                                :class="active ? 'bg-green-100 text-green-700' : 'bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]'"
                                                            >
                                                                <span x-text="active ? 'Active' : 'Inactive'"></span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                            <button wire:click="saveValuePricing({{ $pog->id }})" type="button" wire:loading.attr="disabled" wire:target="saveValuePricing({{ $pog->id }})" class="mt-3 px-4 py-2 rounded-lg bg-[var(--color-primary)] text-white text-sm font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
                                                <span wire:loading.remove wire:target="saveValuePricing({{ $pog->id }})">Save Pricing</span>
                                                <span wire:loading wire:target="saveValuePricing({{ $pog->id }})">Saving...</span>
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="p-8 rounded-xl border border-dashed border-[var(--color-border)] text-center text-[var(--color-ink-muted)]">
                                No option groups attached yet. Click "Attach Option Group" to add Size, Flavor, or any other reusable choice to this product.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- ============ PRICING RULES TAB ============ --}}
                <div x-show="tab === 'pricing'" x-cloak>
                    <div x-data="{ dismissed: localStorage.getItem('tca_pricing_rules_banner_dismissed') === 'true' }" x-show="!dismissed" x-cloak class="mb-5 flex items-start gap-3 p-4 rounded-xl bg-[var(--color-brand-candy-pink)]/40 border border-[var(--color-primary)]/20">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-[var(--color-brand-emerald)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                        <div class="flex-1 text-sm">
                            <p class="font-semibold mb-1">Pricing Rules let choices affect each other</p>
                            <p class="text-[var(--color-ink-muted)]">Example: "IF Size = 8" THEN 2 Layers costs ₦8,000 and 4 Layers is disabled." If two rules conflict, the higher Priority number wins.</p>
                        </div>
                        <button @click="dismissed = true; localStorage.setItem('tca_pricing_rules_banner_dismissed', 'true')" type="button" class="shrink-0 p-1 text-[var(--color-ink-muted)] hover:text-[var(--color-ink)] transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    @if(count($this->ruleConflicts) > 0)
                        <div class="mb-5 p-4 rounded-xl bg-amber-50 border border-amber-300">
                            <p class="text-sm font-semibold text-amber-800 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                                Rule Conflicts Detected
                            </p>
                            <ul class="text-sm text-amber-700 space-y-1 list-disc list-inside">
                                @foreach($this->ruleConflicts as $warning)
                                    <li>{{ $warning }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(! $showRuleEditor)
                        <div class="flex justify-end mb-4">
                            @if($this->attachedOptionGroups->isEmpty())
                                <p class="text-sm text-[var(--color-ink-muted)]">Attach at least one Option Group on the Options tab before creating rules.</p>
                            @else
                                <button wire:click="openCreateRule" type="button" class="px-4 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold text-sm hover:bg-[var(--color-primary-hover)] transition flex items-center gap-2">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    New Rule
                                </button>
                            @endif
                        </div>

                        <div class="space-y-3">
                            @forelse($this->rules as $rule)
                                <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <p class="font-medium">{{ $rule->name }}</p>
                                                <span class="text-xs px-2 py-0.5 rounded-full bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]">Priority {{ $rule->priority }}</span>
                                                @if(! $rule->is_active)
                                                    <span class="text-xs px-2 py-0.5 rounded-full bg-red-100 text-red-600">Inactive</span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-[var(--color-ink-muted)] mt-1 break-words">{{ $this->ruleDescriptions[$rule->id] ?? '' }}</p>
                                        </div>
                                        <div class="flex items-center gap-3 shrink-0">
                                            <button wire:click="openEditRule({{ $rule->id }})" type="button" class="text-sm font-medium text-[var(--color-primary)]">Edit</button>
                                            <button wire:click="confirmDeleteRule({{ $rule->id }})" type="button" class="text-sm font-medium text-red-600">Delete</button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-8 rounded-xl border border-dashed border-[var(--color-border)] text-center text-[var(--color-ink-muted)]">
                                    No pricing rules yet.
                                </div>
                            @endforelse
                        </div>
                    @else
                        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5 space-y-6">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-lg">{{ $editingRuleId ? 'Edit Rule' : 'New Rule' }}</h3>
                                <button wire:click="closeRuleEditor" type="button" class="p-1.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <div class="grid sm:grid-cols-3 gap-4">
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-medium mb-1.5">Rule Name</label>
                                    <input type="text" wire:model="rule_name" placeholder="e.g. 8-inch Layer Pricing" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                                    @error('rule_name') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1.5">Priority</label>
                                    <input type="number" wire:model="rule_priority" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                                    <p class="text-xs text-[var(--color-ink-muted)] mt-1">Higher number wins if two rules conflict.</p>
                                </div>
                            </div>

                            <label class="flex items-center gap-2.5 text-sm cursor-pointer select-none" x-data="{ checked: @entangle('rule_is_active') }">
                                <button type="button" @click="checked = !checked" class="w-5 h-5 rounded border flex items-center justify-center transition shrink-0" :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface-alt)] border-[var(--color-border)]'">
                                    <svg x-show="checked" x-cloak class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                </button>
                                Active
                            </label>

                            <div>
                                <label class="block text-sm font-medium mb-1">When these are selected</label>
                                <p class="text-xs text-[var(--color-ink-muted)] mb-3">Conditions in the same box must ALL match (AND). Separate boxes mean ANY can match (OR).</p>

                                <div class="space-y-3">
                                    @foreach($ruleConditionGroups as $groupIndex => $group)
                                        @if($groupIndex > 0)
                                            <div class="text-center text-xs font-semibold text-[var(--color-ink-muted)]">OR</div>
                                        @endif
                                        <div class="border border-[var(--color-border)] rounded-lg p-3 space-y-2 bg-[var(--color-surface-alt)]">
                                            @foreach($group['conditions'] as $condIndex => $condition)
                                                @if($condIndex > 0)
                                                    <div class="text-center text-xs text-[var(--color-ink-muted)]">AND</div>
                                                @endif
                                                <div class="flex items-center gap-2" x-data="{ open: false }">
                                                    <div class="flex-1 relative">
                                                        <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-left text-sm">
                                                            @php $selected = $this->productOptionValues->firstWhere('option_value_id', $condition['option_value_id']); @endphp
                                                            <span>{{ $selected ? "{$selected['group_name']}: {$selected['value_name']}" : 'Select a value...' }}</span>
                                                            <svg class="w-3.5 h-3.5 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        </button>
                                                        <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-20">
                                                            @foreach($this->productOptionValues as $ov)
                                                                <button @click="open = false; $wire.set('ruleConditionGroups.{{ $groupIndex }}.conditions.{{ $condIndex }}.option_value_id', {{ $ov['option_value_id'] }})" type="button" class="block w-full text-left px-3 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">{{ $ov['group_name'] }}: {{ $ov['value_name'] }}</button>
                                                            @endforeach
                                                        </div>
                                                    </div>

                                                    <select wire:model="ruleConditionGroups.{{ $groupIndex }}.conditions.{{ $condIndex }}.match_type" class="px-2 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-xs">
                                                        <option value="is_selected">is selected</option>
                                                        <option value="is_not_selected">is NOT selected</option>
                                                    </select>

                                                    @if(count($group['conditions']) > 1)
                                                        <button wire:click="removeCondition({{ $groupIndex }}, {{ $condIndex }})" type="button" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition shrink-0">
                                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        </button>
                                                    @endif
                                                </div>
                                            @endforeach

                                            <div class="flex items-center justify-between pt-1">
                                                <button wire:click="addCondition({{ $groupIndex }})" type="button" class="text-xs font-medium text-[var(--color-secondary)] hover:underline">+ Add condition (AND)</button>
                                                @if(count($ruleConditionGroups) > 1)
                                                    <button wire:click="removeConditionGroup({{ $groupIndex }})" type="button" class="text-xs font-medium text-red-500 hover:underline">Remove group</button>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <button wire:click="addConditionGroup" type="button" class="mt-3 text-sm font-medium text-[var(--color-primary)] hover:underline">+ Add condition group (OR)</button>
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1">Then do this</label>
                                <p class="text-xs text-[var(--color-ink-muted)] mb-3">What should happen when the conditions above are met.</p>

                                <div class="space-y-2">
                                    @foreach($ruleActions as $actionIndex => $action)
                                        <div class="border border-[var(--color-border)] rounded-lg p-3 bg-[var(--color-surface-alt)]">
                                            <div class="grid sm:grid-cols-12 gap-2 items-start">
                                                <div class="sm:col-span-2" x-data="{ open: false }">
                                                    <div class="relative">
                                                        <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-left text-xs">
                                                            <span>{{ $action['target_type'] === 'option_value' ? 'Option Value' : 'Option Group' }}</span>
                                                            <svg class="w-3 h-3 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        </button>
                                                        <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-20">
                                                            <button @click="open = false; $wire.set('ruleActions.{{ $actionIndex }}.target_type', 'option_value'); $wire.set('ruleActions.{{ $actionIndex }}.target_id', null)" type="button" class="block w-full text-left px-3 py-2 text-xs hover:bg-[var(--color-surface-alt)] transition">Option Value</button>
                                                            <button @click="open = false; $wire.set('ruleActions.{{ $actionIndex }}.target_type', 'option_group'); $wire.set('ruleActions.{{ $actionIndex }}.target_id', null)" type="button" class="block w-full text-left px-3 py-2 text-xs hover:bg-[var(--color-surface-alt)] transition">Option Group</button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="sm:col-span-3" x-data="{ open: false }">
                                                    <div class="relative">
                                                        <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-left text-xs">
                                                            @if($action['target_type'] === 'option_value')
                                                                @php $selectedTarget = $this->productOptionValues->firstWhere('product_option_value_id', $action['target_id']); @endphp
                                                                <span>{{ $selectedTarget ? "{$selectedTarget['group_name']}: {$selectedTarget['value_name']}" : 'Select...' }}</span>
                                                            @else
                                                                @php $selectedGroupTarget = $this->productOptionGroupsForActions->firstWhere('product_option_group_id', $action['target_id']); @endphp
                                                                <span>{{ $selectedGroupTarget ? $selectedGroupTarget['name'] : 'Select...' }}</span>
                                                            @endif
                                                            <svg class="w-3 h-3 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        </button>
                                                        <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-20">
                                                            @if($action['target_type'] === 'option_value')
                                                                @foreach($this->productOptionValues as $ov)
                                                                    <button @click="open = false; $wire.set('ruleActions.{{ $actionIndex }}.target_id', {{ $ov['product_option_value_id'] }})" type="button" class="block w-full text-left px-3 py-2 text-xs hover:bg-[var(--color-surface-alt)] transition">{{ $ov['group_name'] }}: {{ $ov['value_name'] }}</button>
                                                                @endforeach
                                                            @else
                                                                @foreach($this->productOptionGroupsForActions as $pg)
                                                                    <button @click="open = false; $wire.set('ruleActions.{{ $actionIndex }}.target_id', {{ $pg['product_option_group_id'] }})" type="button" class="block w-full text-left px-3 py-2 text-xs hover:bg-[var(--color-surface-alt)] transition">{{ $pg['name'] }}</button>
                                                                @endforeach
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="sm:col-span-3" x-data="{ open: false }">
                                                    <div class="relative">
                                                        <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-left text-xs">
                                                            <span>{{ \App\Enums\RuleActionType::from($action['action_type'])->label() }}</span>
                                                            <svg class="w-3 h-3 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        </button>
                                                        <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-20">
                                                            @foreach(\App\Enums\RuleActionType::cases() as $type)
                                                                <button @click="open = false; $wire.set('ruleActions.{{ $actionIndex }}.action_type', '{{ $type->value }}')" type="button" class="block w-full text-left px-3 py-2 text-xs hover:bg-[var(--color-surface-alt)] transition">{{ $type->label() }}</button>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="sm:col-span-3">
                                                    @if(in_array($action['action_type'], ['set_price_amount', 'set_min_selections', 'set_max_selections', 'set_price']))
                                                        <input type="number" step="0.01" wire:model="ruleActions.{{ $actionIndex }}.action_value" placeholder="Amount" class="w-full px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-xs">
                                                    @elseif(in_array($action['action_type'], ['set_price_type']))
                                                        <select wire:model="ruleActions.{{ $actionIndex }}.action_value" class="w-full px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface)] text-xs">
                                                            @foreach(\App\Enums\PriceRuleType::cases() as $priceType)
                                                                <option value="{{ $priceType->value }}">{{ $priceType->label() }}</option>
                                                            @endforeach
                                                        </select>
                                                    @else
                                                        <span class="text-xs text-[var(--color-ink-muted)] italic">No value needed</span>
                                                    @endif
                                                </div>

                                                <div class="sm:col-span-1 flex justify-end">
                                                    @if(count($ruleActions) > 1)
                                                        <button wire:click="removeAction({{ $actionIndex }})" type="button" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition">
                                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <button wire:click="addAction" type="button" class="mt-3 text-sm font-medium text-[var(--color-primary)] hover:underline">+ Add action</button>
                            </div>

                            <div class="flex gap-3 pt-4 border-t border-[var(--color-border)]">
                                <button wire:click="closeRuleEditor" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                                <button wire:click="saveRule" type="button" wire:loading.attr="disabled" wire:target="saveRule" class="flex-1 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
                                    <span wire:loading.remove wire:target="saveRule">{{ $editingRuleId ? 'Save Changes' : 'Create Rule' }}</span>
                                    <span wire:loading wire:target="saveRule">Saving...</span>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- ============ VARIANTS TAB ============ --}}
                <div x-show="tab === 'variants'" x-cloak>
                    <div x-data="{ dismissed: localStorage.getItem('tca_variants_banner_dismissed') === 'true' }" x-show="!dismissed" x-cloak class="mb-5 flex items-start gap-3 p-4 rounded-xl bg-[var(--color-brand-candy-pink)]/40 border border-[var(--color-primary)]/20">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-[var(--color-brand-emerald)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                        <div class="flex-1 text-sm">
                            <p class="font-semibold mb-1">Variants are for real stock-tracked combinations</p>
                            <p class="text-[var(--color-ink-muted)]">
                                Unlike Options (which are made-to-order choices), a Variant is a specific combination — like "Red, Large" — with its own SKU, stock, and price. Most cakes won't need this. Use it for ready-made items with real per-size or per-color inventory.
                            </p>
                        </div>
                        <button @click="dismissed = true; localStorage.setItem('tca_variants_banner_dismissed', 'true')" type="button" class="shrink-0 p-1 text-[var(--color-ink-muted)] hover:text-[var(--color-ink)] transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    @if(! $showVariantEditor)
                        <div class="flex justify-end mb-4">
                            @if($this->attachedOptionGroups->isEmpty())
                                <p class="text-sm text-[var(--color-ink-muted)]">Attach at least one Option Group on the Options tab to define variant combinations.</p>
                            @else
                                <button wire:click="openCreateVariant" type="button" class="px-4 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold text-sm hover:bg-[var(--color-primary-hover)] transition flex items-center gap-2">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    New Variant
                                </button>
                            @endif
                        </div>

                        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl overflow-hidden">
                            @forelse($this->variants as $variant)
                                <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-[var(--color-border)] last:border-0">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <p class="font-medium">
                                                {{ $variant->optionValues->pluck('optionValue.name')->join(' / ') }}
                                            </p>
                                            @if(! $variant->is_active)
                                                <span class="text-xs px-2 py-0.5 rounded-full bg-red-100 text-red-600">Inactive</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-[var(--color-ink-muted)] mt-0.5">
                                            SKU: {{ $variant->sku }}
                                            @if($variant->price_override) &middot; ₦{{ number_format($variant->price_override, 2) }} @endif
                                            @if($variant->weight) &middot; {{ $variant->weight }}kg @endif
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0">
                                        <button wire:click="moveVariantUp({{ $variant->id }})" type="button" class="p-1 rounded hover:bg-[var(--color-surface-alt)] transition"><svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"/></svg></button>
                                        <button wire:click="moveVariantDown({{ $variant->id }})" type="button" class="p-1 rounded hover:bg-[var(--color-surface-alt)] transition"><svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg></button>
                                        <button wire:click="openEditVariant({{ $variant->id }})" type="button" class="text-sm font-medium text-[var(--color-primary)]">Edit</button>
                                        <button wire:click="confirmDeleteVariant({{ $variant->id }})" type="button" class="text-sm font-medium text-red-600">Delete</button>
                                    </div>
                                </div>
                            @empty
                                <div class="p-8 text-center text-[var(--color-ink-muted)]">
                                    No variants yet. Variants let you track stock for specific combinations, like "Red, Large."
                                </div>
                            @endforelse
                        </div>
                    @else
                        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5 space-y-5">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-lg">{{ $editingVariantId ? 'Edit Variant' : 'New Variant' }}</h3>
                                <button wire:click="closeVariantEditor" type="button" class="p-1.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">Combination</label>
                                <p class="text-xs text-[var(--color-ink-muted)] mb-3">Pick one value from each attached option group to define this exact variant.</p>
                                <div class="grid sm:grid-cols-2 gap-3">
                                    @foreach($this->variantOptionGroupChoices as $choice)
                                        <div x-data="{ open: false }">
                                            <label class="block text-xs font-medium mb-1">{{ $choice['group_name'] }}</label>
                                            <div class="relative">
                                                <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-left text-sm">
                                                    @php
                                                        $selectedId = $variantOptionValueSelections[$choice['product_option_group_id']] ?? null;
                                                        $selectedValue = collect($choice['values'])->firstWhere('product_option_value_id', $selectedId);
                                                    @endphp
                                                    <span>{{ $selectedValue['name'] ?? 'Select...' }}</span>
                                                    <svg class="w-3.5 h-3.5 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                </button>
                                                <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 max-h-48 overflow-y-auto bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg z-20">
                                                    @foreach($choice['values'] as $val)
                                                        <button @click="open = false; $wire.set('variantOptionValueSelections.{{ $choice['product_option_group_id'] }}', {{ $val['product_option_value_id'] }})" type="button" class="block w-full text-left px-3 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">{{ $val['name'] }}</button>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1.5">SKU</label>
                                    <input type="text" wire:model="variant_sku" placeholder="e.g. CAKE-RED-LG" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                                    @error('variant_sku') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1.5">Barcode</label>
                                    <input type="text" wire:model="variant_barcode" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1.5">Price Override (₦)</label>
                                    <input type="number" step="0.01" wire:model="variant_price_override" placeholder="Leave blank to use product price" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1.5">Weight (kg)</label>
                                    <input type="number" step="0.001" wire:model="variant_weight" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                                </div>
                            </div>

                            <label class="flex items-center gap-2.5 text-sm cursor-pointer select-none" x-data="{ checked: @entangle('variant_is_active') }">
                                <button type="button" @click="checked = !checked" class="w-5 h-5 rounded border flex items-center justify-center transition shrink-0" :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface-alt)] border-[var(--color-border)]'">
                                    <svg x-show="checked" x-cloak class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                </button>
                                Active
                            </label>

                            <div class="flex gap-3 pt-4 border-t border-[var(--color-border)]">
                                <button wire:click="closeVariantEditor" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                                <button wire:click="saveVariant" type="button" wire:loading.attr="disabled" wire:target="saveVariant" class="flex-1 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
                                    <span wire:loading.remove wire:target="saveVariant">{{ $editingVariantId ? 'Save Changes' : 'Create Variant' }}</span>
                                    <span wire:loading wire:target="saveVariant">Saving...</span>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            {{-- ============ SEO TAB ============ --}}
            <div x-show="tab === 'seo'" x-cloak class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5 space-y-5">
                    <div>
                        <label class="block text-sm font-medium mb-1.5">Meta Title</label>
                        <input type="text" wire:model="meta_title" placeholder="Defaults to product name if left blank" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1.5">Meta Description</label>
                        <textarea wire:model="meta_description" rows="3" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition"></textarea>
                    </div>
                </div>
            </div>

        </div>
    </form>

    {{-- Save bar --}}
    <div class="mt-8 pt-6 border-t border-[var(--color-border)] flex gap-3">
        <a href="{{ route('admin.products.index') }}" wire:navigate class="px-5 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</a>
        <button wire:click="save" type="button" wire:loading.attr="disabled" wire:target="save" class="px-5 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
            <span wire:loading.remove wire:target="save">{{ $product->exists ? 'Save Changes' : 'Create Product' }}</span>
            <span wire:loading wire:target="save">Saving...</span>
        </button>
    </div>

    {{-- Inline Category Creation Modal --}}
    <div x-data="{ open: @entangle('showCategoryModal') }" x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <h3 class="font-semibold text-lg mb-4">New Category</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Name</label>
                    <input type="text" wire:model.live="newCategoryName" wire:keydown.enter="createCategoryInline" placeholder="e.g. Cupcakes" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    @error('newCategoryName') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Slug</label>
                    <input type="text" wire:model="newCategorySlug" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="createCategoryInline" type="button" wire:loading.attr="disabled" wire:target="createCategoryInline" class="flex-1 py-2.5 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition">
                    <span wire:loading.remove wire:target="createCategoryInline">Create & Select</span>
                    <span wire:loading wire:target="createCategoryInline">Creating...</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Attach Group Modal --}}
    <div x-data="{ open: @entangle('showAttachGroupModal') }" x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6 max-h-[80vh] flex flex-col">
            <h3 class="font-semibold text-lg mb-4">Attach Option Group</h3>
            <div class="flex-1 overflow-y-auto space-y-2">
                @forelse($this->availableOptionGroups as $group)
                    <button wire:click="attachGroup({{ $group->id }})" type="button" class="w-full text-left px-4 py-3 rounded-lg border border-[var(--color-border)] hover:bg-[var(--color-surface-alt)] transition flex items-center justify-between">
                        <span class="text-sm font-medium">{{ $group->name }}</span>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]">{{ $group->display_type->label() }}</span>
                    </button>
                @empty
                    <p class="text-sm text-center text-[var(--color-ink-muted)] py-6">All active option groups are already attached, or none exist yet.</p>
                @endforelse
            </div>
            <button @click="open = false" type="button" class="mt-4 w-full py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Close</button>
        </div>
    </div>

    {{-- Detach Confirmation Modal --}}
    <div x-data="{ open: @entangle('showDetachGroupModal') }" x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <h3 class="font-semibold text-lg mb-2">Detach this option group?</h3>
            <p class="text-sm text-[var(--color-ink-muted)]">All pricing set for this product's values in this group will be lost.</p>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="performDetachGroup" type="button" class="flex-1 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Detach</button>
            </div>
        </div>
    </div>

    {{-- Delete Rule Modal --}}
    <div x-data="{ open: @entangle('showDeleteRuleModal') }" x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <h3 class="font-semibold text-lg mb-2">Delete this rule?</h3>
            <p class="text-sm text-[var(--color-ink-muted)]">This cannot be undone.</p>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="performDeleteRule" type="button" class="flex-1 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Delete</button>
            </div>
        </div>
    </div>

    {{-- Delete Variant Modal --}}
    <div x-data="{ open: @entangle('showDeleteVariantModal') }" x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <h3 class="font-semibold text-lg mb-2">Delete this variant?</h3>
            <p class="text-sm text-[var(--color-ink-muted)]">This cannot be undone.</p>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="performDeleteVariant" type="button" class="flex-1 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Delete</button>
            </div>
        </div>
    </div>

    {{-- Delete Image Modal --}}
    <div x-data="{ open: @entangle('showDeleteImageModal') }" x-show="open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <h3 class="font-semibold text-lg mb-2">Remove this image?</h3>
            <p class="text-sm text-[var(--color-ink-muted)]">This image will be permanently deleted.</p>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Cancel</button>
                <button wire:click="performDeleteImage" type="button" class="flex-1 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Remove</button>
            </div>
        </div>
    </div>
</div>