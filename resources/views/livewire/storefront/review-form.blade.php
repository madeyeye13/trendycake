<div class="bg-[var(--color-surface-alt)] p-5 mb-6">
    @if($submitted)
        <div class="text-center py-4">
            <svg class="w-10 h-10 mx-auto text-[var(--color-brand-emerald)] mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.286z"/></svg>
            <p class="font-medium">Thanks for your review!</p>
            <p class="text-sm text-[var(--color-ink-muted)] mt-1">It'll appear here once approved.</p>
            <button wire:click="$set('submitted', false)" type="button" class="text-sm font-medium text-[var(--color-primary)] hover:underline mt-3">Write another review</button>
        </div>
    @else
        <h3 class="font-semibold mb-3">Write a Review</h3>

        <form wire:submit="submit" class="space-y-4">
            <div x-data="{ hover: 0 }">
                <label class="block text-sm font-medium mb-1.5">Your Rating</label>
                <div class="flex gap-1">
                    @for($i = 1; $i <= 5; $i++)
                        <button
                            @mouseenter="hover = {{ $i }}"
                            @mouseleave="hover = 0"
                            wire:click="setRating({{ $i }})"
                            type="button"
                            class="p-0.5"
                        >
                            <svg class="w-7 h-7 transition" :class="({{ $i }} <= hover || (hover === 0 && {{ $i }} <= {{ $rating }})) ? 'text-amber-400' : 'text-[var(--color-border)]'" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.922-.755 1.688-1.539 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.784.57-1.838-.196-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.98 9.385c-.783-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.286-3.958z"/>
                            </svg>
                        </button>
                    @endfor
                </div>
                @error('rating') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Your Name</label>
                    <input type="text" wire:model="customer_name" class="w-full px-4 py-2.5 border border-[var(--color-border)] bg-[var(--color-surface)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    @error('customer_name') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Email (optional)</label>
                    <input type="email" wire:model="customer_email" class="w-full px-4 py-2.5 border border-[var(--color-border)] bg-[var(--color-surface)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    @error('customer_email') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1.5">Your Review</label>
                <textarea wire:model="comment" rows="3" class="w-full px-4 py-2.5 border border-[var(--color-border)] bg-[var(--color-surface)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition"></textarea>
            </div>

            <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="px-5 py-2.5 bg-[var(--color-primary)] text-white font-semibold text-sm hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
                <span wire:loading.remove wire:target="submit">Submit Review</span>
                <span wire:loading wire:target="submit">Submitting...</span>
            </button>
        </form>
    @endif
</div>