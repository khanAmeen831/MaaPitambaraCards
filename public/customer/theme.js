(() => {
    const storageKey = 'customer-theme';
    const root = document.documentElement;
    let theme = 'light';

    try {
        theme = localStorage.getItem(storageKey) === 'dark' ? 'dark' : 'light';
    } catch (error) {
        console.warn('Theme preference could not be read from storage.', error);
    }

    function applyTheme(value) {
        theme = value;
        root.dataset.theme = theme;
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            button.setAttribute('aria-pressed', String(theme === 'dark'));
        });
    }

    applyTheme(theme);

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element) || !event.target.closest('[data-theme-toggle]')) {
            return;
        }

        applyTheme(theme === 'dark' ? 'light' : 'dark');

        try {
            localStorage.setItem(storageKey, theme);
        } catch (error) {
            console.warn('Theme preference could not be saved.', error);
        }
    });

    document.addEventListener('livewire:navigated', () => applyTheme(theme));
    window.addEventListener('storage', (event) => {
        if (event.key === storageKey || event.key === null) {
            applyTheme(event.newValue === 'dark' ? 'dark' : 'light');
        }
    });
})();
