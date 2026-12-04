(() => {
    const key = 'simanda-theme';
    const preference = matchMedia('(prefers-color-scheme: dark)');
    const stored = () => {
        try { return localStorage.getItem(key); } catch { return null; }
    };
    function apply(value) {
        const dark = value === 'dark' || (value !== 'light' && preference.matches);
        document.documentElement.dataset.theme = dark ? 'dark' : 'light';
        document.querySelectorAll('[data-theme-toggle]').forEach(button => {
            button.setAttribute('aria-pressed', String(dark));
        });
        window.dispatchEvent(new Event('simanda-theme'));
    }
    apply(stored());
    document.addEventListener('DOMContentLoaded', () => apply(stored()));
    document.addEventListener('click', event => {
        if (!event.target.closest('[data-theme-toggle]')) return;
        const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        try { localStorage.setItem(key, next); } catch {}
        apply(next);
    });
    preference.addEventListener('change', () => { if (!stored()) apply(null); });
    window.addEventListener('storage', event => { if (!event.key || event.key === key) apply(stored()); });
})();
