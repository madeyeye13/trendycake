<div class="max-w-sm mx-auto px-4 py-16 text-center">
    <img src="{{ asset('images/logo.png') }}" alt="Trendy Cake Affairs" class="h-14 w-auto mx-auto mb-4">
    <h1 class="text-xl font-bold">Verify Your Email</h1>
    <p class="text-sm text-[var(--color-ink-muted)] mt-1">We sent a 6-digit code to <strong>{{ $email }}</strong></p>

    <form wire:submit="verify" class="mt-6 space-y-4 text-left">
        <div>
            <label class="block text-sm font-medium mb-1.5 text-center">Verification Code</label>
            <input type="text" wire:model="code" maxlength="6" inputmode="numeric" placeholder="000000" class="w-full px-4 py-3 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] text-center text-2xl tracking-[0.5em] font-semibold focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
            @error('code') <p class="text-sm text-red-500 mt-1.5 text-center">{{ $message }}</p> @enderror
        </div>

        <button type="submit" wire:loading.attr="disabled" wire:target="verify" class="w-full py-3 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
            <span wire:loading.remove wire:target="verify">Verify Email</span>
            <span wire:loading wire:target="verify">Verifying...</span>
        </button>
    </form>

    <div x-data="{ cooldown: @entangle('resendCooldown') }" x-init="$watch('cooldown', value => { if (value > 0) { let interval = setInterval(() => { cooldown--; if (cooldown <= 0) clearInterval(interval); }, 1000) } })">
        <button wire:click="resend" type="button" wire:loading.attr="disabled" wire:target="resend" :disabled="cooldown > 0" class="mt-4 text-sm font-medium text-[var(--color-primary)] hover:underline disabled:opacity-50 disabled:cursor-not-allowed">
            <span x-show="cooldown === 0">Didn't get a code? Resend</span>
            <span x-show="cooldown > 0">Resend available in <span x-text="cooldown"></span>s</span>
        </button>
    </div>
</div>