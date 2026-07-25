<header x-data class="h-16 shrink-0 flex items-center justify-between px-4 lg:px-6 border-b border-[var(--color-border)] bg-[var(--color-surface)] sticky top-0 z-30">
    <div class="flex items-center gap-3">
        <button
            @click="$dispatch('open-mobile-nav')"
            type="button"
            class="lg:hidden p-2 -ml-2 rounded-lg hover:bg-[var(--color-surface-alt)] transition"
            aria-label="Open menu"
        >
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
        </button>
        <img src="{{ asset('images/logo.png') }}" alt="TCA" class="h-8 w-auto lg:hidden">
    </div>

    <div class="flex items-center gap-3">
        <livewire:admin.theme-toggle />

        <div class="w-px h-6 bg-[var(--color-border)]"></div>

        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" type="button" class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition">
                <div class="w-8 h-8 rounded-full bg-[var(--color-primary)] text-white flex items-center justify-center text-sm font-semibold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <span class="hidden sm:block text-sm font-medium">{{ auth()->user()->name }}</span>
                <svg class="w-3.5 h-3.5 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>

            <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 mt-2 w-48 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg overflow-hidden z-50">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-500 hover:bg-[var(--color-surface-alt)] transition">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>