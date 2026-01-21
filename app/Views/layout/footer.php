</div> <!-- Fin du main-content -->
    
    <!-- FOOTER -->
    <footer class="main-footer">
        <p class="mb-0">
            &copy; <?= date('Y') ?> RabatFitness - Tous droits réservés
        </p>
    </footer>
    
    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script personnalisé -->
    <script>
        // Marquer le lien actif dans le menu
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.sidebar .nav-link');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });
        });
    </script>
    
</body>
</html>