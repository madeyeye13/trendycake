<div class="max-w-2xl mx-auto px-4 py-16 text-center">
    @if(! $order)
        <p class="text-lg font-medium">We couldn't find your order.</p>
        <a href="{{ url('/shop') }}" class="inline-block mt-6 px-6 py-3 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition">Continue Shopping</a>
    @elseif($order->status->value === 'paid')
        <svg class="w-16 h-16 mx-auto text-[var(--color-brand-emerald)] mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.286z"/></svg>
        <h1 class="text-2xl font-bold">Payment Successful!</h1>
        <p class="text-[var(--color-ink-muted)] mt-2">Order Number: <strong>{{ $order->order_number }}</strong></p>
        <p class="text-sm text-[var(--color-ink-muted)] mt-1">A confirmation email is on its way to {{ $order->customer_email }}.</p>
        <a href="{{ url('/') }}" class="inline-block mt-6 px-6 py-3 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition">Back to Home</a>
    @elseif($order->status->value === 'awaiting_payment')
        <svg class="w-16 h-16 mx-auto text-amber-500 mb-4 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
        <h1 class="text-2xl font-bold">Confirming Your Payment...</h1>
        <p class="text-[var(--color-ink-muted)] mt-2">This usually takes just a moment. Refresh this page shortly.</p>
        <p class="text-sm text-[var(--color-ink-muted)] mt-1">Order Number: <strong>{{ $order->order_number }}</strong></p>
    @else
        <svg class="w-16 h-16 mx-auto text-red-500 mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <h1 class="text-2xl font-bold">Payment Not Completed</h1>
        <p class="text-[var(--color-ink-muted)] mt-2">Order Number: <strong>{{ $order->order_number }}</strong></p>
        <a href="{{ url('/checkout') }}" class="inline-block mt-6 px-6 py-3 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition">Try Again</a>
    @endif
</div>