<div class="max-w-sm mx-auto px-4 py-16 text-center">
    <img src="{{ asset('images/logo.png') }}" alt="Trendy Cake Affairs" class="h-14 w-auto mx-auto mb-4">

    @if($sent)
        <h1 class="text-xl font-bold">Check Your Email</h1>
        <p class="text-sm text-[var(--color-ink-muted)] mt-2">If an account exists for <strong>{{ $email }}</strong>, we've sent a reset code.</p>
        <a href="{{ route('password.reset') }}" class="inline-block mt-6 px-6 py-3 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition">
            Enter Reset Code
        </a>
    @else
        <h1 class="text-xl font-bold">Forgot Password?</h1>
        <p class="text-sm text-[var(--color-ink-muted)] mt-1">Enter your email and we'll send you a reset code.</p>

        <form wire:submit="send" class="mt-6 space-y-4 text-left">
            <div>
                <label class="block text-sm font-medium mb-1.5">Email</label>
                <input type="email" wire:model="email" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                @error('email') <p class="text-sm text-red-500 mt-1.5">{{ $message }}</p> @enderror
            </div>
            <button type="submit" wire:loading.attr="disabled" wire:target="send" class="w-full py-3 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
                <span wire:loading.remove wire:target="send">Send Reset Code</span>
                <span wire:loading wire:target="send">Sending...</span>
            </button>
        </form>
    @endif
</div>