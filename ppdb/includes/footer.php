    <script>
        // Mobile sidebar toggle
        const menuBtn = document.getElementById('menuBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        if (menuBtn && sidebar) {
            menuBtn.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
                overlay?.classList.toggle('hidden');
            });
            overlay?.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                overlay?.classList.add('hidden');
            });
        }
    </script>
</body>
</html>
