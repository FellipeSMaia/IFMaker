
<script>
    (() => {
        try {
            const theme = localStorage.getItem('ifmaker-theme');
            if (theme === 'dark' || theme === 'contrast') {
                document.documentElement.setAttribute('data-theme', theme);
            } else if (theme === 'light') {
                document.documentElement.removeAttribute('data-theme');
            }
        } catch (_) {}
        document.currentScript?.remove();
    })();
</script>
