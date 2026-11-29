import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.store('theme', {
    mode: document.documentElement.classList.contains('light') ? 'light' : 'dark',

    get isDark() {
        return this.mode === 'dark';
    },

    set(mode) {
        const next = mode === 'light' ? 'light' : 'dark';
        this.mode = next;
        const root = document.documentElement;
        root.classList.remove('light', 'dark');
        root.classList.add(next);
        root.dataset.theme = next;

        try {
            localStorage.setItem('tensor_theme', next);
        } catch (e) {
            // Ignore storage access errors in private browsing
        }

        document.cookie = `tensor_theme=${next}; path=/; max-age=31536000; SameSite=Lax`;
    },

    toggle() {
        this.set(this.isDark ? 'light' : 'dark');
    },
});

Alpine.start();
