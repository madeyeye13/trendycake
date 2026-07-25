<div>

    {{-- ============ HERO ============ --}}
    <livewire:storefront.hero-carousel />

    {{-- ============ VALUE PROPS ============ --}}
    <section class="py-14 lg:py-20 bg-[var(--color-surface)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid sm:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-[var(--color-brand-candy-pink)] flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-[var(--color-brand-emerald)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6"/></svg>
                </div>
                <h3 class="font-semibold mb-2">Fully Customizable</h3>
                <p class="text-sm text-[var(--color-ink-muted)]">Choose your size, flavor, filling and frosting — every cake is built around your preference.</p>
            </div>
            <div class="text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-[var(--color-brand-candy-pink)] flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-[var(--color-brand-emerald)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="font-semibold mb-2">Fresh, On Your Date</h3>
                <p class="text-sm text-[var(--color-ink-muted)]">Every order is baked to your delivery date — never from a freezer, never a rush job.</p>
            </div>
            <div class="text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-[var(--color-brand-candy-pink)] flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-[var(--color-brand-emerald)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-semibold mb-2">Trusted in Lagos</h3>
                <p class="text-sm text-[var(--color-ink-muted)]">Based in Ikeja, delivering beautifully finished cakes across Lagos for every kind of celebration.</p>
            </div>
        </div>
    </section>

    {{-- ============ CATEGORY TEASERS (static placeholders — real Categories come in Module 2) ============ --}}
    <section class="py-14 lg:py-20 bg-[var(--color-surface-alt)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 class="text-2xl lg:text-3xl font-bold text-[var(--color-ink)]">Shop by Occasion</h2>
                <p class="text-[var(--color-ink-muted)] mt-2">Every cake, tailored to the moment it's made for.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['label' => 'Birthday Cakes', 'href' => '/shop/birthday-cakes'],
                    ['label' => 'Wedding Cakes', 'href' => '/shop/wedding-cakes'],
                    ['label' => 'Cupcakes', 'href' => '/shop/cupcakes'],
                    ['label' => 'Cookies & Pastries', 'href' => '/shop/cookies-pastries'],
                ] as $category)
                    <a href="{{ url($category['href']) }}" class="group block rounded-xl overflow-hidden border border-[var(--color-border)] bg-[var(--color-surface)] hover:shadow-none">
                        <div class="aspect-square bg-[var(--color-brand-candy-pink)] flex items-center justify-center">
                            <span class="text-[var(--color-brand-emerald)] font-semibold text-sm">Image coming soon</span>
                        </div>
                        <div class="p-4 text-center">
                            <span class="font-semibold group-hover:text-[var(--color-primary)] transition">{{ $category['label'] }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ CTA BANNER ============ --}}
    <section class="py-14 lg:py-16 bg-[var(--color-brand-emerald)]">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-2xl lg:text-3xl font-bold text-white">Planning something special?</h2>
            <p class="text-white/80 mt-3">Get a custom quote for weddings, corporate events, and large orders — tailored to your guest count and vision.</p>
            <a href="{{ url('/custom-cakes') }}" class="inline-block mt-6 px-6 py-3 rounded-lg bg-white text-[var(--color-brand-emerald)] font-semibold hover:bg-white/90 transition">
                Request a Quote
            </a>
        </div>
    </section>

</div>