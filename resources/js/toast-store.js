document.addEventListener('alpine:init', () => {
    Alpine.store('toast', {
        items: [],

        push(type, message, duration = 4000) {
            const id = Date.now() + Math.random();
            this.items.push({ id, type, message });

            setTimeout(() => this.dismiss(id), duration);
        },

        dismiss(id) {
            this.items = this.items.filter(t => t.id !== id);
        },
    });

    // Listen for Livewire-dispatched 'toast' events from any component
    Livewire.on('toast', (event) => {
        const data = Array.isArray(event) ? event[0] : event;
        Alpine.store('toast').push(data.type ?? 'success', data.message ?? '');
    });
});