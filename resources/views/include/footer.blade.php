<footer class="bg-dark text-white mt-auto">
    <div class="container py-5">
        <div class="row g-4">
            <!-- Colonne 1 - Logo et réseaux sociaux -->
            <div class="col-lg-4 mb-4 mb-lg-0">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-code-slash fs-3 text-primary me-2"></i>
                    <h3 class="h4 mb-0 text-uppercase fw-bold">OURCMS</h3>
                </div>
                <p class="text-light">Plateforme de création de sites statiques modernes et performants.</p>
                <div class="mt-3 social-icons">
                    <a href="#" class="text-white me-3 fs-5" data-bs-toggle="tooltip" title="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white me-3 fs-5" data-bs-toggle="tooltip" title="Twitter"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-white me-3 fs-5" data-bs-toggle="tooltip" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white fs-5" data-bs-toggle="tooltip" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <!-- Colonne 2 - Liens rapides -->
            <div class="col-lg-4 mb-4 mb-lg-0">
                <h5 class="text-uppercase fw-bold mb-4">Liens rapides</h5>
                <div class="row">
                    <div class="col-6">
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="{{ url('/') }}" class="text-white text-decoration-none footer-link">Accueil</a></li>
                            <li class="mb-2"><a href="{{ route('about') }}" class="text-white text-decoration-none footer-link">À propos</a></li>
                            <li class="mb-2"><a href="{{ route('services') }}" class="text-white text-decoration-none footer-link">Services</a></li>

                        </ul>
                    </div>
                    <div class="col-6">
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="{{ route('portfolio') }}" class="text-white text-decoration-none footer-link">Réalisations</a></li>
                            <li class="mb-2"><a href="{{ route('galerie') }}" class="text-white text-decoration-none footer-link">Galerie</a></li>
                            <li class="mb-2"><a href="{{ route('contact') }}" class="text-white text-decoration-none footer-link">Contact</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Colonne 3 - Contact -->
            <div class="col-lg-4">
                <h5 class="text-uppercase fw-bold mb-4">Contactez-nous</h5>
                <ul class="list-unstyled">
                    <li class="mb-3 d-flex align-items-center">
                        <i class="bi bi-envelope me-3 text-primary"></i>
                        <a href="mailto:contact@ourcms.com" class="text-white text-decoration-none footer-link">laboumarcleon@gmail.com</a>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <i class="bi bi-phone me-3 text-primary"></i>
                        <a href="tel:+22891273639" class="text-white text-decoration-none footer-link">+228 91 27 36 39</a>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <i class="bi bi-geo-alt me-3 text-primary"></i>
                        <span>Lomé, TOGO</span>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <div class="text-center pt-3">
            <p class="mb-0 small">
                &copy; {{ date('Y') }} OURCMS. Tous droits réservés.
                <span class="mx-2">•</span>
                <a href="#" class="text-white text-decoration-none footer-link">Mentions légales</a>
                <span class="mx-2">•</span>
                <a href="#" class="text-white text-decoration-none footer-link">Politique de confidentialité</a>
            </p>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Scripts personnalisés -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Activation des tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Gestion du menu actif
    const currentPath = window.location.pathname;
    document.querySelectorAll('.nav-link').forEach(link => {
        const linkPath = new URL(link.href).pathname;
        if ((currentPath === '/' && linkPath === '/') ||
            (currentPath.startsWith(linkPath) && linkPath !== '/')) {
            link.classList.add('active');
        }
    });

    // Fermeture du menu mobile
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function() {
            const navbarCollapse = document.getElementById('mainNav');
            if (navbarCollapse.classList.contains('show')) {
                new bootstrap.Collapse(navbarCollapse).hide();
            }
        });
    });

    // Gestion du dropdown utilisateur
    const userDropdown = document.getElementById('userDropdown');
    if (userDropdown) {
        const dropdownToggle = userDropdown.querySelector('.dropdown-toggle');
        const dropdownMenu = userDropdown.querySelector('.dropdown-menu');

        // Hover sur desktop
        if (window.innerWidth > 992) {
            userDropdown.addEventListener('mouseenter', () => {
                const dropdown = bootstrap.Dropdown.getOrCreateInstance(dropdownToggle);
                dropdown.show();
            });

            userDropdown.addEventListener('mouseleave', () => {
                const dropdown = bootstrap.Dropdown.getInstance(dropdownToggle);
                dropdown.hide();
            });
        }

        // Fermeture au clic sur un item
        dropdownMenu.querySelectorAll('.dropdown-item').forEach(item => {
            item.addEventListener('click', () => {
                bootstrap.Dropdown.getInstance(dropdownToggle).hide();
            });
        });
    }
});
</script>

@stack('scripts')
