<script>
    // Dipasang sebelum halaman tampil agar tidak berkedip
    (() => {
        let tema;
        try { tema = localStorage.getItem('tema'); } catch {}
        const gelap = tema ? tema === 'gelap' : matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.classList.toggle('dark', gelap);
    })();
</script>