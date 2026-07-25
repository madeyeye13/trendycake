<div>
    @if($submitted)
        <div class="text-center py-10 border border-[var(--color-border)]">
            <svg class="w-14 h-14 mx-auto text-[var(--color-brand-emerald)] mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.286z"/></svg>
            <h3 class="text-lg font-bold">Request Submitted!</h3>
            <p class="text-sm text-[var(--color-ink-muted)] mt-2 max-w-sm mx-auto">
                Thank you — we've received your request and will get back to you with a quote within 24 hours.
            </p>
            <button wire:click="$set('submitted', false)" type="button" class="mt-5 text-sm font-medium text-[var(--color-primary)] hover:underline">
                Submit another request
            </button>
        </div>
    @else
        <form wire:submit="submit" class="space-y-5">

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1.5">Full Name <span class="text-[var(--color-primary)]">*</span></label>
                    <input type="text" wire:model="customer_name" class="w-full px-4 py-2.5 border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    @error('customer_name') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Email <span class="text-[var(--color-primary)]">*</span></label>
                    <input type="email" wire:model="customer_email" class="w-full px-4 py-2.5 border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    @error('customer_email') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1.5">Phone Number <span class="text-[var(--color-primary)]">*</span></label>
                <input type="tel" wire:model="customer_phone" placeholder="080..." class="w-full px-4 py-2.5 border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                @error('customer_phone') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="border-t border-[var(--color-border)] pt-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-[var(--color-ink-muted)] mb-3">Tell us about your event</p>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1.5">Occasion</label>
                        <input type="text" wire:model="occasion" placeholder="e.g. Wedding, Corporate event" class="w-full px-4 py-2.5 border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1.5">Delivery Date</label>
                        <input type="date" wire:model="delivery_date" class="w-full px-4 py-2.5 border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                        @error('delivery_date') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1.5">Guest Count</label>
                        <input type="number" wire:model="guest_count" min="1" class="w-full px-4 py-2.5 border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1.5">Number of Tiers</label>
                        <input type="number" wire:model="tier_count" min="1" class="w-full px-4 py-2.5 border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium mb-1.5">Your Budget (₦)</label>
                    <input type="number" wire:model="budget" step="0.01" placeholder="Optional — helps us tailor a quote" class="w-full px-4 py-2.5 border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1.5">Inspiration Images</label>
                <div class="grid grid-cols-4 gap-2">
                    @foreach($inspirationImages as $index => $image)
                        <div class="relative aspect-square">
                            <img src="{{ $image->temporaryUrl() }}" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                    <label class="aspect-square border-2 border-dashed border-[var(--color-border)] flex flex-col items-center justify-center gap-1 cursor-pointer text-[var(--color-ink-muted)] hover:bg-[var(--color-surface-alt)] transition">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        <span class="text-xs">Add</span>
                        <input type="file" wire:model="inspirationImages" multiple accept="image/*" class="hidden">
                    </label>
                </div>
                @error('inspirationImages.*') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1.5">Additional Notes</label>
                <textarea wire:model="notes" rows="4" placeholder="Describe your vision, colors, theme, dietary requirements, etc." class="w-full px-4 py-2.5 border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition"></textarea>
            </div>

            <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="w-full py-3 bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
                <span wire:loading.remove wire:target="submit">Request a Quote</span>
                <span wire:loading wire:target="submit">Submitting...</span>
            </button>
        </form>
    @endif
</div>