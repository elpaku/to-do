import './bootstrap';

(function () {
    const KEY = 'theme';
    const prefersDark = () =>
        window.matchMedia('(prefers-color-scheme: dark)').matches;
    const root = document.documentElement;

    function apply(theme) {
        if (theme === 'dark' || (theme === 'system' && prefersDark())) {
            root.classList.add('dark');
        } else {
            root.classList.remove('dark');
        }
    }

    function set(theme) {
        try {
            localStorage.setItem(KEY, theme);
        } catch (_) {}
        apply(theme);
        highlight(theme);
    }

    function get() {
        try {
            return localStorage.getItem(KEY) || 'system';
        } catch (_) {
            return 'system';
        }
    }

    function highlight(theme) {
        document.querySelectorAll('[data-theme]').forEach((btn) => {
            const active = btn.getAttribute('data-theme') === theme;
            btn.classList.toggle('ring-2', active);
            btn.classList.toggle('ring-blue-500', active);
            btn.classList.toggle('border-blue-500', active);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        highlight(get());
        document.body.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-theme]');
            if (!btn) return;
            set(btn.getAttribute('data-theme'));
        });
    });

    // Aktualizacja gdy system zmienia motyw
    try {
        window
            .matchMedia('(prefers-color-scheme: dark)')
            .addEventListener('change', () => {
                if (get() === 'system') apply('system');
            });
    } catch (e) {}
})();
