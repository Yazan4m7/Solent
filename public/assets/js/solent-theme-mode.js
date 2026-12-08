(() => {
    const key = 'solent-theme';
    const root = document.documentElement;
    const system = window.matchMedia('(prefers-color-scheme: dark)');
    let preference = null;
    let toggle;

    try {
        const saved = localStorage.getItem(key);
        if (saved === 'light' || saved === 'dark') preference = saved;
    } catch {
        // The switch still works for the current page if storage is unavailable.
    }

    function applyTheme() {
        const mode = preference ?? (system.matches ? 'dark' : 'light');
        const changed = root.dataset.solentTheme !== mode;
        root.dataset.solentTheme = mode;
        toggle?.setAttribute('aria-pressed', String(mode === 'dark'));

        if (changed) document.dispatchEvent(new Event('solent:theme-changed'));
    }

    applyTheme();
    system.addEventListener?.('change', applyTheme);

    document.addEventListener('DOMContentLoaded', () => {
        toggle = document.querySelector('.solent-theme-toggle');
        if (!toggle) return;

        applyTheme();
        toggle.addEventListener('click', () => {
            preference = root.dataset.solentTheme === 'dark' ? 'light' : 'dark';
            try {
                localStorage.setItem(key, preference);
            } catch {
                // Keep the choice in memory for this page.
            }
            applyTheme();
        });
        toggle.hidden = false;
    });
})();
