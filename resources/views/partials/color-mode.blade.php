<script>
    (() => {
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)');

        const applyColorMode = ({ matches }) => {
            document.documentElement.dataset.bsTheme = matches ? 'dark' : 'light';
        };

        applyColorMode(prefersDark);
        prefersDark.addEventListener('change', applyColorMode);
    })();
</script>
