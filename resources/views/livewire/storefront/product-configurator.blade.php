<div class="space-y-6">
    @foreach($this->groups as $pog)
        @php
            $group = $pog->optionGroup;
            $type = $group->display_type;
        @endphp

        <div>
            <div class="flex items-center justify-between mb-2">
                <label class="text-sm font-semibold">
                    {{ $group->name }}
                    @if($pog->isRequired())
                        <span class="text-[var(--color-primary)]">*</span>
                    @endif
                </label>
            </div>

            @if($type->value === 'radio')
                <div class="flex flex-wrap gap-2">
                    @foreach($pog->optionValues->where('is_active', true)->whereNotIn('id', $disabledOptionValueIds) as $pov)
                        <button
                            wire:click="selectValue({{ $pog->option_group_id }}, {{ $pov->option_value_id }})"
                            type="button"
                            class="px-4 py-2 border text-sm font-medium transition"
                            style="border-color: {{ ($selections[$pog->option_group_id] ?? null) === $pov->option_value_id ? 'var(--color-primary)' : 'var(--color-border)' }}; background-color: {{ ($selections[$pog->option_group_id] ?? null) === $pov->option_value_id ? 'var(--color-primary)' : 'transparent' }}; color: {{ ($selections[$pog->option_group_id] ?? null) === $pov->option_value_id ? 'white' : 'var(--color-ink)' }};"
                        >
                            {{ $pov->optionValue->name }}
                        </button>
                    @endforeach
                </div>

            @elseif($type->value === 'dropdown')
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-4 py-2.5 border border-[var(--color-border)] text-left text-sm">
                        @php $selected = $pog->optionValues->firstWhere('option_value_id', $selections[$pog->option_group_id] ?? null); @endphp
                        <span>{{ $selected?->optionValue->name ?? 'Select...' }}</span>
                        <svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <div x-show="open" @click.outside="open = false" x-cloak class="absolute left-0 right-0 mt-1 bg-[var(--color-surface)] border border-[var(--color-border)] z-20 max-h-56 overflow-y-auto">
                        @foreach($pog->optionValues->where('is_active', true)->whereNotIn('id', $disabledOptionValueIds) as $pov)
                            <button @click="open = false" wire:click="selectValue({{ $pog->option_group_id }}, {{ $pov->option_value_id }})" type="button" class="block w-full text-left px-4 py-2 text-sm hover:bg-[var(--color-surface-alt)] transition">
                                {{ $pov->optionValue->name }}
                            </button>
                        @endforeach
                    </div>
                </div>

            @elseif(in_array($type->value, ['checkbox', 'multi_select']))
                <div class="flex flex-wrap gap-2">
                    @foreach($pog->optionValues->where('is_active', true)->whereNotIn('id', $disabledOptionValueIds) as $pov)
                        <button
                            wire:click="selectValue({{ $pog->option_group_id }}, {{ $pov->option_value_id }})"
                            type="button"
                            class="px-4 py-2 border text-sm font-medium transition"
                            style="border-color: {{ ($selections[$pog->option_group_id] ?? null) === $pov->option_value_id ? 'var(--color-primary)' : 'var(--color-border)' }}; background-color: {{ ($selections[$pog->option_group_id] ?? null) === $pov->option_value_id ? 'var(--color-primary)' : 'transparent' }}; color: {{ ($selections[$pog->option_group_id] ?? null) === $pov->option_value_id ? 'white' : 'var(--color-ink)' }};"
                        >
                            {{ $pov->optionValue->name }}
                        </button>
                    @endforeach
                </div>
                <p class="text-xs text-[var(--color-ink-muted)] mt-1">Note: multi-select combination pricing is limited in this version — one value at a time is priced accurately.</p>

            @elseif($type->value === 'color')
                <div class="flex flex-wrap gap-2">
                    @foreach($pog->optionValues->where('is_active', true)->whereNotIn('id', $disabledOptionValueIds) as $pov)
                        @php $hex = $pov->optionValue->meta['hex'] ?? '#cccccc'; @endphp
                        <button
                            wire:click="selectValue({{ $pog->option_group_id }}, {{ $pov->option_value_id }})"
                            type="button"
                            class="w-9 h-9 rounded-full border-2 transition"
                            style="background-color: {{ $hex }}; border-color: {{ ($selections[$pog->option_group_id] ?? null) === $pov->option_value_id ? 'var(--color-primary)' : 'var(--color-border)' }};"
                            title="{{ $pov->optionValue->name }}"
                            aria-label="{{ $pov->optionValue->name }}"
                        ></button>
                    @endforeach
                </div>

            @elseif($type->value === 'text')
                <input type="text" wire:model.blur="freeTextValues.{{ $group->id }}" class="w-full px-4 py-2.5 border border-[var(--color-border)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition" placeholder="{{ $group->description ?: 'Enter ' . strtolower($group->name) }}">

            @elseif($type->value === 'textarea')
                <textarea wire:model.blur="freeTextValues.{{ $group->id }}" rows="3" class="w-full px-4 py-2.5 border border-[var(--color-border)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition" placeholder="{{ $group->description ?: 'Enter ' . strtolower($group->name) }}"></textarea>

            @elseif($type->value === 'number')
                <input type="number" wire:model.blur="freeTextValues.{{ $group->id }}" class="w-full px-4 py-2.5 border border-[var(--color-border)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">

            @elseif($type->value === 'date')
                <input type="date" wire:model.blur="freeTextValues.{{ $group->id }}" class="w-full px-4 py-2.5 border border-[var(--color-border)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">

            @elseif($type->value === 'time')
                <input type="time" wire:model.blur="freeTextValues.{{ $group->id }}" class="w-full px-4 py-2.5 border border-[var(--color-border)] text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">

            @elseif(in_array($type->value, ['image', 'file']))
                <label class="flex flex-col items-center justify-center gap-2 py-8 border-2 border-dashed border-[var(--color-border)] cursor-pointer text-[var(--color-ink-muted)] hover:bg-[var(--color-surface-alt)] transition">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l-3.75 3.75M12 9.75l3.75 3.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm">{{ $uploads[$group->id] ?? false ? 'File selected' : 'Click to upload' }}</span>
                    <input type="file" wire:model="uploads.{{ $group->id }}" class="hidden" @if($type->value === 'image') accept="image/*" @endif>
                </label>
                @if(isset($group->accepted_file_types) && $group->accepted_file_types)
                    <p class="text-xs text-[var(--color-ink-muted)] mt-1">Accepted: {{ implode(', ', $group->accepted_file_types) }}</p>
                @endif
            @endif
        </div>
    @endforeach

    {{-- Live price panel --}}
    <div class="border-t border-[var(--color-border)] pt-5" x-data="{ qty: @entangle('quantity'), unitPrice: @entangle('totalPrice') }">
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm font-medium">Total Price</span>
            <span class="relative inline-flex items-center gap-2">
                <span
                    wire:loading.class="opacity-30"
                    wire:target="selectValue"
                    class="text-2xl font-bold transition"
                    x-text="(() => { const rate = ($store.currency.active) || { symbol: '₦', rate: 1, decimals: 2 }; const converted = qty * unitPrice * rate.rate; return rate.symbol + converted.toLocaleString(undefined, { minimumFractionDigits: rate.decimals, maximumFractionDigits: rate.decimals }); })()"
                ></span>
                <svg wire:loading wire:target="selectValue" class="w-4 h-4 animate-spin text-[var(--color-primary)]" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
            </span>
        </div>

        <div class="flex items-center gap-3 mb-4">
            <span class="text-sm font-medium">Quantity</span>
            <div class="flex items-center border border-[var(--color-border)] overflow-hidden">
                <button @click="qty = Math.max(1, qty - 1)" type="button" class="w-9 h-9 flex items-center justify-center hover:bg-[var(--color-surface-alt)] transition">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/></svg>
                </button>
                <span class="w-10 text-center text-sm font-medium" x-text="qty"></span>
                <button @click="qty = qty + 1" type="button" class="w-9 h-9 flex items-center justify-center hover:bg-[var(--color-surface-alt)] transition">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <button wire:click="buyNow" type="button" wire:loading.attr="disabled" wire:target="buyNow,addToCart" class="py-3 border-2 border-[var(--color-brand-emerald)] text-[var(--color-brand-emerald)] font-semibold hover:bg-[var(--color-brand-emerald)] hover:text-white transition disabled:opacity-60">
                <span wire:loading.remove wire:target="buyNow">Buy Now</span>
                <span wire:loading wire:target="buyNow">...</span>
            </button>
            <button wire:click="addToCart" type="button" wire:loading.attr="disabled" wire:target="buyNow,addToCart" class="py-3 bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
                <span wire:loading.remove wire:target="addToCart">Add to Cart</span>
                <span wire:loading wire:target="addToCart">Adding...</span>
            </button>
        </div>
    </div>
</div>