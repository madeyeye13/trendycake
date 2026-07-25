<button
    x-data="{ liked: {{ $isWishlisted ? 'true' : 'false' }} }"
    @click="liked = !liked; $wire.toggleWishlist()"
    type="button"
    class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center hover:bg-white transition z-10"
    aria-label="Toggle wishlist"
>
    <svg class="w-4.5 h-4.5 transition" :class="liked ? 'text-[var(--color-primary)]' : 'text-[var(--color-ink-muted)]'" :fill="liked ? 'currentColor' : 'none'" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
    </svg>
</button>