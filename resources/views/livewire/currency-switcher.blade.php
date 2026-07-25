<div
    x-data="{ open: false }"
    x-init="
        window.__CURRENCY_RATES__ = @js($currencies);
        window.__CURRENT_CURRENCY__ = @js($current);
        $store.currency.rates = window.__CURRENCY_RATES__;
        $store.currency.current = window.__CURRENT_CURRENCY__;
        $store.currency.applyToDom();
    "
    class="relative"
>
    <button
        @click="open = !open"
        type="button"
        class="flex items-center gap-2 px-3 py-2 rounded-lg border border-[var(--color-border)] text-sm font-medium text-[var(--color-ink)] hover:bg-[var(--color-surface-alt)] transition"
    >
        <span x-text="$store.currency.active.code"></span>
        <svg class="w-3 h-3" viewBox="0 0 12 12" fill="none">
            <path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>

    <div
        x-show="open"
        @click.outside="open = false"
        x-cloak
        class="absolute right-0 mt-2 min-w-[140px] bg-[var(--color-surface)] border border-[var(--color-border)] rounded-lg overflow-hidden z-50"
    >
        <template x-for="rate in $store.currency.rates" :key="rate.code">
            <button
                type="button"
                @click="
                    $store.currency.switchTo(rate.code);
                    $wire.switchTo(rate.code);
                    open = false;
                "
                class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition"
                :class="rate.code === $store.currency.current ? 'text-[var(--color-primary)] font-semibold' : 'text-[var(--color-ink)]'"
                x-text="rate.code"
            ></button>
        </template>
    </div>
</div>