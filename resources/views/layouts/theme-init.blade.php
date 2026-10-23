{{-- Aplica o tema salvo antes da primeira pintura, para a página não "piscar" no tema claro. --}}
<script>
    try {
        var tema = localStorage.getItem('ifmaker-theme');
        if (tema === 'dark' || tema === 'contrast') {
            document.documentElement.setAttribute('data-theme', tema);
        }
    } catch (e) {}
</script>
