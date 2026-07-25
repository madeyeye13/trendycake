<div>
    <div class="space-y-6">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <a href="{{ url('/account/orders') }}" class="text-sm text-[var(--color-primary)] hover:underline flex items-center gap-1 mb-2">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                    Back to Order History
                </a>
                <h1 class="text-xl font-bold">{{ $order->order_number }}</h1>
                <p class="text-sm text-[var(--color-ink-muted)]">Placed {{ $order->created_at->format('M j, Y') }}</p>
            </div>
            @if($order->canBeCancelled())
                <button wire:click="confirmCancel" type="button" class="px-4 py-2 rounded-lg border border-red-300 text-red-600 text-sm font-medium hover:bg-red-50 transition">
                    Cancel Order
                </button>
            @endif
        </div>

        {{-- Status timeline --}}
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5">
            @php
                $statusColors = [
                    'pending' => 'bg-[var(--color-surface-alt)] text-[var(--color-ink-muted)]',
                    'awaiting_payment' => 'bg-amber-100 text-amber-700',
                    'paid' => 'bg-blue-100 text-blue-700',
                    'processing' => 'bg-blue-100 text-blue-700',
                    'ready' => 'bg-indigo-100 text-indigo-700',
                    'out_for_delivery' => 'bg-indigo-100 text-indigo-700',
                    'completed' => 'bg-green-100 text-green-700',
                    'cancelled' => 'bg-red-100 text-red-700',
                    'refunded' => 'bg-red-100 text-red-700',
                    'failed' => 'bg-red-100 text-red-700',
                ];
            @endphp
            <span class="inline-block px-3 py-1.5 rounded-full text-sm font-medium {{ $statusColors[$order->status->value] ?? '' }}">
                {{ $order->status->label() }}
            </span>

            @if($order->status->value === 'out_for_delivery' || $order->tracking_number || $order->driver_name)
                <div class="mt-4 pt-4 border-t border-[var(--color-border)] space-y-1">
                    <p class="text-sm font-semibold">Delivery Details</p>
                    @if($order->driver_name)
                        <p class="text-sm text-[var(--color-ink-muted)]">Driver: {{ $order->driver_name }} {{ $order->driver_phone ? '· ' . $order->driver_phone : '' }}</p>
                    @endif
                    @if($order->tracking_number)
                        <p class="text-sm text-[var(--color-ink-muted)]">Tracking Number: {{ $order->tracking_number }}</p>
                    @endif
                    @if($order->tracking_url)
                        <a href="{{ $order->tracking_url }}" target="_blank" class="text-sm text-[var(--color-primary)] hover:underline">Track Package →</a>
                    @endif
                </div>
            @endif
        </div>

        {{-- Items --}}
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5">
            <h2 class="font-semibold mb-4">Items</h2>
            <div class="space-y-3">
                @foreach($order->items as $item)
                    <div class="flex gap-3 pb-3 border-b border-[var(--color-border)] last:border-0 last:pb-0">
                        <div class="flex-1">
                            <p class="text-sm font-medium">{{ $item->product_name }}</p>
                            @if($item->selections_display)
                                <p class="text-xs text-[var(--color-ink-muted)]">{{ collect($item->selections_display)->map(fn($s) => "{$s['group']}: {$s['value']}")->join(', ') }}</p>
                            @endif
                            <p class="text-xs text-[var(--color-ink-muted)]">Qty {{ $item->quantity }}</p>
                        </div>
                        <span class="text-sm font-semibold">₦{{ number_format($item->line_total, 2) }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Delivery Address --}}
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5">
            <h2 class="font-semibold mb-2">Delivery Address</h2>
            <p class="text-sm text-[var(--color-ink-muted)]">
                {{ $order->customer_name }} · {{ $order->customer_phone }}<br>
                {{ $order->street_address }}, {{ $order->city }}, {{ $order->state }}, {{ $order->country }}<br>
                Delivery Date: {{ $order->delivery_date?->format('M j, Y') ?? '—' }}
            </p>
            @if(! $order->canAddressBeChanged())
                <p class="text-xs text-amber-600 mt-2">This order has shipped — the address can no longer be changed.</p>
            @endif
        </div>

        {{-- Financial breakdown --}}
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl p-5">
            <h2 class="font-semibold mb-3">Order Summary</h2>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-[var(--color-ink-muted)]">Subtotal</span><span>₦{{ number_format($order->subtotal, 2) }}</span></div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between"><span class="text-[var(--color-brand-emerald)]">Discount</span><span class="text-[var(--color-brand-emerald)]">−₦{{ number_format($order->discount_amount, 2) }}</span></div>
                @endif
                <div class="flex justify-between"><span class="text-[var(--color-ink-muted)]">Shipping</span><span>{{ $order->shipping_fee !== null ? '₦' . number_format($order->shipping_fee, 2) : 'TBD' }}</span></div>
                <div class="flex justify-between"><span class="text-[var(--color-ink-muted)]">Processing Fee</span><span>₦{{ number_format($order->processing_fee, 2) }}</span></div>
                @if($order->vat_amount > 0)
                    <div class="flex justify-between"><span class="text-[var(--color-ink-muted)]">VAT</span><span>₦{{ number_format($order->vat_amount, 2) }}</span></div>
                @endif
                <div class="flex justify-between font-bold text-base pt-2 border-t border-[var(--color-border)]"><span>Total</span><span>₦{{ number_format($order->total, 2) }}</span></div>
            </div>
        </div>
    </div>

    {{-- Cancel confirmation modal --}}
    <div x-data="{ open: @entangle('showCancelModal') }" x-show="open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="open" x-transition class="relative bg-[var(--color-surface)] rounded-xl max-w-sm w-full p-6">
            <h3 class="font-semibold text-lg mb-2">Cancel this order?</h3>
            <p class="text-sm text-[var(--color-ink-muted)]">If payment was made, a refund will be initiated automatically. This cannot be undone.</p>
            <div class="flex gap-3 mt-6">
                <button @click="open = false" type="button" class="flex-1 py-2.5 rounded-lg border border-[var(--color-border)] font-medium hover:bg-[var(--color-surface-alt)] transition">Keep Order</button>
                <button wire:click="cancelOrder" type="button" class="flex-1 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Yes, Cancel</button>
            </div>
        </div>
    </div>
</div>