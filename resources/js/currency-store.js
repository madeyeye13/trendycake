document.addEventListener('alpine:init', () => {
    Alpine.store('currency', {
        rates: window.__CURRENCY_RATES__ || [],
        current: window.__CURRENT_CURRENCY__ || 'NGN',

        init() {
            this.applyToDom();
        },

        get active() {
            return this.rates.find(r => r.code === this.current) || this.rates[0];
        },

        switchTo(code) {
            this.current = code;
            this.applyToDom();

            if (window.Livewire) {
                window.Livewire.dispatch('currency-changed', { code });
            }

            fetch('/currency/switch', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ code }),
            });
        },

        format(baseAmountNgn) {
            const rate = this.active;
            const converted = baseAmountNgn * rate.rate;
            return rate.symbol + converted.toLocaleString(undefined, {
                minimumFractionDigits: rate.decimals,
                maximumFractionDigits: rate.decimals,
            });
        },

        applyToDom() {
            document.querySelectorAll('[data-price-ngn]').forEach(el => {
                const base = parseFloat(el.getAttribute('data-price-ngn'));
                el.textContent = this.format(base);
            });
        },
    });
});

document.addEventListener('livewire:navigated', () => {
    Alpine.store('currency').applyToDom();
});

Livewire.hook('morph.updated', () => {
    Alpine.store('currency').applyToDom();
});