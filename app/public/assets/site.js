(() => {
    const root = document.documentElement;
    const savedTheme = localStorage.getItem('gcm-theme');

    if (savedTheme === 'dark' || savedTheme === 'light') {
        root.dataset.theme = savedTheme;
    }

    document.querySelectorAll('.theme-toggle').forEach((toggle) => {
        const updateToggle = () => {
            const isDark = root.dataset.theme === 'dark';
            toggle.setAttribute('aria-label', `Switch to ${isDark ? 'light' : 'dark'} mode`);
            toggle.textContent = isDark ? '◐' : '☼';
        };

        updateToggle();
        toggle.addEventListener('click', () => {
            root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('gcm-theme', root.dataset.theme);
            document.querySelectorAll('.theme-toggle').forEach((button) => {
                button.setAttribute('aria-label', `Switch to ${root.dataset.theme === 'dark' ? 'light' : 'dark'} mode`);
                button.textContent = root.dataset.theme === 'dark' ? '◐' : '☼';
            });
        });
    });

    document.querySelectorAll('.player-search, .demo-form').forEach((form) => {
        form.addEventListener('submit', (event) => event.preventDefault());
    });
})();
