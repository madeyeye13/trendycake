<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Breadcrumb --}}
    <nav class="text-sm text-[var(--color-ink-muted)] mb-6 flex items-center gap-2 flex-wrap">
        <a href="{{ url('/') }}" class="hover:text-[var(--color-primary)] transition">Home</a>
        <span>/</span>
        <a href="{{ url('/shop') }}" class="hover:text-[var(--color-primary)] transition">Shop</a>
        @if($product->primaryCategory->first())
            <span>/</span>
            <span>{{ $product->primaryCategory->first()->name }}</span>
        @endif
        <span>/</span>
        <span class="text-[var(--color-ink)]">{{ $product->name }}</span>
    </nav>

    <div class="grid lg:grid-cols-2 gap-10">
        {{-- ===== Gallery ===== --}}
        <div>
            <div class="aspect-square bg-[var(--color-surface-alt)] overflow-hidden">
                @if($activeImageUrl)
                    <img src="{{ $activeImageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-[var(--color-ink-muted)]">
                        <svg class="w-14 h-14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159M14.25 8.25h.008v.008h-.008V8.25zM3.75 21h16.5a1.5 1.5 0 001.5-1.5V4.5A1.5 1.5 0 0020.25 3H3.75a1.5 1.5 0 00-1.5 1.5v15a1.5 1.5 0 001.5 1.5z"/></svg>
                    </div>
                @endif
            </div>

            @php
                $thumbnails = collect([$product->getFirstMediaUrl('featured', 'thumb')])
                    ->merge($product->getMedia('gallery')->sortBy('order_column')->map(fn($m) => $m->getUrl('thumb')))
                    ->filter()->unique()->values();
            @endphp

            @if($thumbnails->count() > 1)
                <div class="flex gap-2 mt-3">
                    @foreach($thumbnails as $thumbUrl)
                        <button wire:click="setActiveImage('{{ $thumbUrl }}')" type="button" class="w-16 h-16 overflow-hidden border-2 transition" style="border-color: {{ $activeImageUrl === $thumbUrl ? 'var(--color-primary)' : 'transparent' }}">
                            <img src="{{ $thumbUrl }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ===== Info + Actions ===== --}}
        <div>
            @if($product->primaryCategory->first())
                <span class="text-xs font-medium text-[var(--color-ink-muted)] uppercase tracking-wide">{{ $product->primaryCategory->first()->name }}</span>
            @endif

            <div class="flex items-start justify-between gap-3 mt-1">
                <h1 class="text-2xl lg:text-3xl font-bold">{{ $product->name }}</h1>
                <button
                    wire:ignore.self
                    x-data="{ liked: {{ $isWishlisted ? 'true' : 'false' }} }"
                    @click="liked = !liked; $wire.toggleWishlist()"
                    type="button"
                    class="shrink-0 w-10 h-10 rounded-full border border-[var(--color-border)] flex items-center justify-center hover:bg-[var(--color-surface-alt)] transition"
                    aria-label="Toggle wishlist"
                >
                    <svg class="w-5 h-5 transition" :class="liked ? 'text-[var(--color-primary)]' : 'text-[var(--color-ink-muted)]'" :fill="liked ? 'currentColor' : 'none'" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                    </svg>
                </button>
            </div>

            @if($product->reviewCount() > 0)
                <div class="flex items-center gap-1.5 mt-2">
                    <div class="flex">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= round($product->averageRating()) ? 'text-amber-400' : 'text-[var(--color-border)]' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.922-.755 1.688-1.539 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.784.57-1.838-.196-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.98 9.385c-.783-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.286-3.958z"/></svg>
                        @endfor
                    </div>
                    <span class="text-sm text-[var(--color-ink-muted)]">{{ $product->averageRating() }} ({{ $product->reviewCount() }} review{{ $product->reviewCount() === 1 ? '' : 's' }})</span>
                </div>
            @else
                <p class="text-sm text-[var(--color-ink-muted)] mt-2">No reviews yet</p>
            @endif

            <div class="mt-4">
                @if($product->product_type->value === 'quote')
                    <span class="text-xl font-semibold text-[var(--color-secondary)]">Custom Quote</span>
                @elseif($product->product_type->value === 'configurable')
                    <span class="text-3xl font-bold" data-price-ngn="{{ $product->base_price }}">From ₦{{ number_format($product->base_price, 2) }}</span>
                @else
                    <span class="text-3xl font-bold" data-price-ngn="{{ $product->base_price }}">₦{{ number_format($product->base_price, 2) }}</span>
                @endif
            </div>

            @if($product->short_description)
                <p class="text-sm text-[var(--color-ink-muted)] mt-3 leading-relaxed">{{ $product->short_description }}</p>
            @endif

            {{-- ===== Product meta details ===== --}}
            <div class="grid grid-cols-2 gap-x-4 gap-y-1.5 mt-4 text-xs">
                <div class="flex justify-between border-b border-[var(--color-border)] py-1.5">
                    <span class="text-[var(--color-ink-muted)]">SKU</span>
                    <span class="font-medium">{{ $product->id ? 'TCA-' . str_pad($product->id, 5, '0', STR_PAD_LEFT) : '—' }}</span>
                </div>
                <div class="flex justify-between border-b border-[var(--color-border)] py-1.5">
                    <span class="text-[var(--color-ink-muted)]">Availability</span>
                    <span class="font-medium text-green-700">In Stock</span>
                </div>
                <div class="flex justify-between border-b border-[var(--color-border)] py-1.5">
                    <span class="text-[var(--color-ink-muted)]">Category</span>
                    <span class="font-medium">{{ $product->categories->pluck('name')->join(', ') ?: '—' }}</span>
                </div>
                <div class="flex justify-between border-b border-[var(--color-border)] py-1.5">
                    <span class="text-[var(--color-ink-muted)]">Type</span>
                    <span class="font-medium">{{ ucfirst($product->product_type->value) }}</span>
                </div>
            </div>

            <div class="border-t border-[var(--color-border)] my-6"></div>

            {{-- ===== Type-specific action area ===== --}}
            @if($product->product_type->value === 'simple')
                <livewire:storefront.simple-product-actions :product="$product" />
            @elseif($product->product_type->value === 'configurable')
                <livewire:storefront.product-configurator :product="$product" />
            @else
                <livewire:storefront.quote-request-form :product="$product" />
            @endif

            {{-- ===== Trust badges ===== --}}
            <div class="grid grid-cols-2 gap-3 mt-6">
                <div class="flex items-center gap-2 text-xs text-[var(--color-ink-muted)]">
                    <svg class="w-4 h-4 shrink-0 text-[var(--color-brand-emerald)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v11.177m0-11.177L12.62 5.09A2.062 2.062 0 0011.096 4.5H4.125C3.504 4.5 3 5.004 3 5.625v10.5c0 .621.504 1.125 1.125 1.125H4.5"/></svg>
                    Fast delivery across Lagos
                </div>
                <div class="flex items-center gap-2 text-xs text-[var(--color-ink-muted)]">
                    <svg class="w-4 h-4 shrink-0 text-[var(--color-brand-emerald)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.286z"/></svg>
                    Freshly baked to order
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Description / Reviews Tabs ===== --}}
    <div x-data="{ tab: 'description' }" class="border-t border-[var(--color-border)] mt-10 pt-8">
        <div class="flex items-center gap-1 border-b border-[var(--color-border)] mb-6">
            <button @click="tab = 'description'" type="button" class="px-4 py-2.5 text-sm font-medium border-b-2 transition" :class="tab === 'description' ? 'border-[var(--color-primary)] text-[var(--color-primary)]' : 'border-transparent text-[var(--color-ink-muted)] hover:text-[var(--color-ink)]'">
                Description
            </button>
            <button @click="tab = 'reviews'" type="button" class="px-4 py-2.5 text-sm font-medium border-b-2 transition" :class="tab === 'reviews' ? 'border-[var(--color-primary)] text-[var(--color-primary)]' : 'border-transparent text-[var(--color-ink-muted)] hover:text-[var(--color-ink)]'">
                Reviews ({{ $product->reviewCount() }})
            </button>
        </div>

        <div x-show="tab === 'description'" x-cloak>
            @if($product->description)
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
            @else
                <p class="text-sm text-[var(--color-ink-muted)]">No description available.</p>
            @endif
        </div>

        <div x-show="tab === 'reviews'" x-cloak>
            <livewire:storefront.review-form :product="$product" :key="'review-form-'.$product->id" />

            @forelse($this->reviews as $review)
                <div class="border-b border-[var(--color-border)] py-4 last:border-0">
                    <div class="flex items-center gap-2">
                        <div class="flex">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-amber-400' : 'text-[var(--color-border)]' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.922-.755 1.688-1.539 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.784.57-1.838-.196-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.98 9.385c-.783-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.286-3.958z"/></svg>
                            @endfor
                        </div>
                        <span class="text-sm font-semibold">{{ $review->customer_name }}</span>
                        @if($review->is_verified_purchase)
                            <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700">Verified Purchase</span>
                        @endif
                    </div>
                    @if($review->comment)
                        <p class="text-sm text-[var(--color-ink-muted)] mt-2">{{ $review->comment }}</p>
                    @endif
                    <p class="text-xs text-[var(--color-ink-muted)] mt-1">{{ $review->created_at->diffForHumans() }}</p>
                </div>
            @empty
                <p class="text-sm text-[var(--color-ink-muted)]">No reviews yet — be the first to review this product.</p>
            @endforelse
        </div>
    </div>

    {{-- ===== Related products ===== --}}
    @if($this->relatedProducts->isNotEmpty())
        <div class="border-t border-[var(--color-border)] mt-10 pt-8">
            <h2 class="text-lg font-bold mb-4">You Might Also Like</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
                @foreach($this->relatedProducts as $related)
                    <x-storefront.product-card-picker :product="$related" />
                @endforeach
            </div>
        </div>
    @endif
</div>