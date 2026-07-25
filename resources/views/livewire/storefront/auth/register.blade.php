<div class="max-w-md mx-auto px-4 py-16" x-data="{ showPassword: false, showConfirm: false }">
    <div class="text-center mb-8">
        <img src="{{ asset('images/logo.png') }}" alt="Trendy Cake Affairs" class="h-14 w-auto mx-auto mb-4">
        <h1 class="text-xl font-bold">Create Your Account</h1>
        <p class="text-sm text-[var(--color-ink-muted)] mt-1">Sign up to track orders and check out faster.</p>
    </div>

    <form wire:submit="register" class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1.5">Full Name</label>
            <input type="text" wire:model="name" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
            @error('name') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1.5">Email</label>
            <input type="email" wire:model="email" class="w-full px-4 py-2.5 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
            @error('email') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1.5">Password</label>
            <div class="relative">
                <input :type="showPassword ? 'text' : 'password'" wire:model="password" class="w-full px-4 py-2.5 pr-11 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-[var(--color-ink-muted)]" tabindex="-1">
                    <svg x-show="!showPassword" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <svg x-show="showPassword" x-cloak class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                </button>
            </div>
            @error('password') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1.5">Confirm Password</label>
            <div class="relative">
                <input :type="showConfirm ? 'text' : 'password'" wire:model="password_confirmation" class="w-full px-4 py-2.5 pr-11 rounded-lg border border-[var(--color-border)] bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] transition">
                <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3 top-1/2 -translate-y-1/2 text-[var(--color-ink-muted)]" tabindex="-1">
                    <svg x-show="!showConfirm" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <svg x-show="showConfirm" x-cloak class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                </button>
            </div>
        </div>

        <label class="flex items-start gap-2.5 text-sm cursor-pointer select-none" x-data="{ checked: @entangle('agreeToTerms') }">
            <button type="button" @click="checked = !checked" class="w-5 h-5 mt-0.5 rounded border flex items-center justify-center transition shrink-0" :class="checked ? 'bg-[var(--color-primary)] border-[var(--color-primary)]' : 'bg-[var(--color-surface-alt)] border-[var(--color-border)]'">
                <svg x-show="checked" x-cloak class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            </button>
            <span class="text-[var(--color-ink-muted)]">I agree to the <a href="/terms" target="_blank" class="text-[var(--color-primary)] underline">Terms & Conditions</a> and <a href="/privacy" target="_blank" class="text-[var(--color-primary)] underline">Privacy Policy</a>.</span>
        </label>
        @error('agreeToTerms') <p class="text-sm text-red-500">{{ $message }}</p> @enderror

        <button type="submit" wire:loading.attr="disabled" wire:target="register" class="w-full py-3 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition disabled:opacity-60">
            <span wire:loading.remove wire:target="register">Create Account</span>
            <span wire:loading wire:target="register">Creating...</span>
        </button>

        <p class="text-center text-sm text-[var(--color-ink-muted)]">
            Already have an account? <a href="{{ route('login') }}" class="text-[var(--color-primary)] font-medium hover:underline">Sign in</a>
        </p>
    </form>
</div>