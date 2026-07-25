<div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded-xl overflow-hidden">
    <div class="p-5 border-b border-[var(--color-border)]">
        <h1 class="font-semibold text-lg">Order History</h1>
    </div>

    @if($this->orders->isEmpty())
        <div class="text-center py-16">
            <svg class="w-12 h-12 mx-auto text-[var(--color-ink-muted)] mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
            <p class="text-sm text-[var(--color-ink-muted)]">You haven't placed any orders yet.</p>
            <a href="{{ url('/shop') }}" class="inline-block mt-4 text-sm font-medium text-[var(--color-primary)] hover:underline">Start Shopping</a>
        </div>
    @else
        <div class="divide-y divide-[var(--color-border)]">
            @foreach($this->orders as $order)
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
                <a href="{{ url('/account/orders/' . $order->order_number) }}" class="flex items-center justify-between p-5 hover:bg-[var(--color-surface-alt)] transition">
                    <div>
                        <p class="font-medium text-sm">{{ $order->order_number }}</p>
                        <p class="text-xs text-[var(--color-ink-muted)] mt-0.5">{{ $order->created_at->format('M j, Y') }}</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $statusColors[$order->status->value] ?? '' }}">{{ $order->status->label() }}</span>
                        <span class="font-semibold text-sm">₦{{ number_format($order->total, 2) }}</span>
                        <svg class="w-4 h-4 text-[var(--color-ink-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="p-5 border-t border-[var(--color-border)]">
            {{ $this->orders->links() }}
        </div>
    @endif
</div>