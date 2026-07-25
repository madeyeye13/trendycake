@php
    $general = app(\App\Settings\GeneralSettings::class);
@endphp

<header class="sticky top-0 z-40 bg-[var(--color-surface)] border-b border-[var(--color-border)]" x-data="{ mobileOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2 shrink-0">
                <img
                    src="{{ $general->logo_path ? asset($general->logo_path) : asset('images/logo.png') }}"
                    alt="{{ $general->site_name }} — Custom Cakes & Confectionery"
                    class="h-10 lg:h-12 w-auto"
                >
            </a>

            {{-- Desktop nav --}}
            <nav class="hidden lg:flex items-center gap-8 text-sm font-medium">
                <a href="{{ url('/') }}" class="hover:text-[var(--color-primary)] transition">Home</a>
                <a href="{{ url('/shop') }}" class="hover:text-[var(--color-primary)] transition">Shop</a>
                <a href="{{ url('/custom-cakes') }}" class="hover:text-[var(--color-primary)] transition">Custom Cakes</a>
                <a href="{{ url('/about') }}" class="hover:text-[var(--color-primary)] transition">About</a>
                <a href="{{ url('/contact') }}" class="hover:text-[var(--color-primary)] transition">Contact</a>
            </nav>

            {{-- Right side: currency, cart, mobile toggle --}}
            <div class="flex items-center gap-3">
                <livewire:currency-switcher />

                <livewire:storefront.cart-badge />

                {{-- Mobile hamburger — custom, no native controls --}}
                <button
                    @click="mobileOpen = !mobileOpen"
                    type="button"
                    class="lg:hidden p-2 rounded-lg hover:bg-[var(--color-surface-alt)] transition"
                    aria-label="Toggle menu"
                >
                    <svg x-show="!mobileOpen" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu panel --}}
    <div
        x-show="mobileOpen"
        x-cloak
        x-transition
        @click.outside="mobileOpen = false"
        class="lg:hidden border-t border-[var(--color-border)] bg-[var(--color-surface)]"
    >
        <nav class="flex flex-col px-4 py-3 gap-1 text-sm font-medium">
            <a href="{{ url('/') }}" class="px-3 py-2.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">Home</a>
            <a href="{{ url('/shop') }}" class="px-3 py-2.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">Shop</a>
            <a href="{{ url('/custom-cakes') }}" class="px-3 py-2.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">Custom Cakes</a>
            <a href="{{ url('/about') }}" class="px-3 py-2.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">About</a>
            <a href="{{ url('/contact') }}" class="px-3 py-2.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">Contact</a>
        </nav>
    </div>
</header>