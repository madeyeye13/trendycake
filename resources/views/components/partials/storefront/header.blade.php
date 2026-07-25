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
                    class="h-16 lg:h-12 w-auto"
                >
                <span class="font-semibold text-sm sm:text-base text-[var(--color-ink)] leading-tight">{{ $general->site_name }}</span>
            </a>

            {{-- Desktop nav --}}
            <nav class="hidden lg:flex items-center gap-8 text-sm font-medium">
                <a href="{{ url('/') }}" class="hover:text-[var(--color-primary)] transition">Home</a>
                <a href="{{ url('/shop') }}" class="hover:text-[var(--color-primary)] transition">Shop</a>
                <a href="{{ url('/custom-cakes') }}" class="hover:text-[var(--color-primary)] transition">Custom Cakes</a>
                <a href="{{ url('/about') }}" class="hover:text-[var(--color-primary)] transition">About</a>
                <a href="{{ url('/contact') }}" class="hover:text-[var(--color-primary)] transition">Contact</a>
            </nav>

            {{-- Right side --}}
            <div class="flex items-center gap-1 sm:gap-3">
                {{-- Currency + Account: desktop only --}}
                <div class="hidden lg:block">
                    <livewire:currency-switcher />
                </div>

                <div class="hidden lg:block">
                    @auth
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" type="button" class="flex items-center gap-2 p-2 rounded-lg hover:bg-[var(--color-surface-alt)] transition">
                                <div class="w-7 h-7 rounded-full bg-[var(--color-primary)] text-white flex items-center justify-center text-xs font-semibold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            </button>
                            <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 mt-2 w-48 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg overflow-hidden z-50">
                                <div class="px-4 py-3 border-b border-[var(--color-border)]">
                                    <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-[var(--color-ink-muted)] truncate">{{ auth()->user()->email }}</p>
                                </div>
                                <a href="{{ url('/account') }}" class="block px-4 py-2.5 text-sm hover:bg-[var(--color-surface-alt)] transition">My Account</a>
                                <a href="{{ url('/account/orders') }}" class="block px-4 py-2.5 text-sm hover:bg-[var(--color-surface-alt)] transition">Order History</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-500 hover:bg-[var(--color-surface-alt)] transition">Sign Out</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" type="button" class="p-2 rounded-lg hover:bg-[var(--color-surface-alt)] transition" aria-label="Account">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </button>
                            <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 mt-2 w-44 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg overflow-hidden z-50">
                                <a href="{{ route('login') }}" class="block px-4 py-2.5 text-sm hover:bg-[var(--color-surface-alt)] transition">Sign In</a>
                                <a href="{{ route('register') }}" class="block px-4 py-2.5 text-sm hover:bg-[var(--color-surface-alt)] transition">Create Account</a>
                            </div>
                        </div>
                    @endauth
                </div>

                {{-- Cart: always visible --}}
                <livewire:storefront.cart-badge />

                {{-- Mobile hamburger --}}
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
        <div class="px-4 py-3 border-b border-[var(--color-border)]">
            <livewire:currency-switcher />
        </div>

        <nav class="flex flex-col px-4 py-3 gap-1 text-sm font-medium">
            <a href="{{ url('/') }}" class="px-3 py-2.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">Home</a>
            <a href="{{ url('/shop') }}" class="px-3 py-2.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">Shop</a>
            <a href="{{ url('/custom-cakes') }}" class="px-3 py-2.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">Custom Cakes</a>
            <a href="{{ url('/about') }}" class="px-3 py-2.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">About</a>
            <a href="{{ url('/contact') }}" class="px-3 py-2.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">Contact</a>
            <div class="border-t border-[var(--color-border)] mt-2 pt-2">
                @auth
                    <div class="flex items-center gap-2 px-3 py-2">
                        <div class="w-7 h-7 rounded-full bg-[var(--color-primary)] text-white flex items-center justify-center text-xs font-semibold shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="text-sm truncate">{{ auth()->user()->name }}</span>
                    </div>
                    <a href="{{ url('/account') }}" class="block px-3 py-2.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">My Account</a>
                    <a href="{{ url('/account/orders') }}" class="block px-3 py-2.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">Order History</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2.5 rounded-lg text-red-500 hover:bg-[var(--color-surface-alt)] transition">Sign Out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">Sign In</a>
                    <a href="{{ route('register') }}" class="block px-3 py-2.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">Create Account</a>
                @endauth
            </div>
        </nav>
    </div>
</header>