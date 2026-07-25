<div
    x-data="{ theme: @entangle('theme') }"
    x-init="document.documentElement.classList.toggle('dark', theme === 'dark')"
    x-effect="document.documentElement.classList.toggle('dark', theme === 'dark')"
    class="flex items-center gap-1 p-1 rounded-lg bg-[var(--color-surface-alt)] border border-[var(--color-border)]"
>
    <button
        @click="theme = 'light'; $wire.setTheme('light')"
        type="button"
        class="p-1.5 rounded-md transition"
        :class="theme === 'light' ? 'bg-[var(--color-surface)] text-[var(--color-primary)]' : 'text-[var(--color-ink-muted)] hover:text-[var(--color-ink)]'"
        aria-label="Light mode"
    >
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5m0 15V21m9-9h-1.5M4.5 12H3m15.364 6.364l-1.06-1.06M6.696 6.696l-1.06-1.06m12.728 0l-1.06 1.06M6.696 17.304l-1.06 1.06M16.5 12a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
    </button>
    <button
        @click="theme = 'dark'; $wire.setTheme('dark')"
        type="button"
        class="p-1.5 rounded-md transition"
        :class="theme === 'dark' ? 'bg-[var(--color-surface)] text-[var(--color-primary)]' : 'text-[var(--color-ink-muted)] hover:text-[var(--color-ink)]'"
        aria-label="Dark mode"
    >
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
    </button>
</div>