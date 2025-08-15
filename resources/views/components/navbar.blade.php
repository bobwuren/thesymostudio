<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">OURCMS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Menu principal centré -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item mx-2">
                    <a class="nav-link @if(request()->routeIs('home')) active @endif" href="{{ route('home') }}">Accueil</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link @if(request()->routeIs('services')) active @endif" href="{{ route('services') }}">Services</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link @if(request()->routeIs('portfolio')) active @endif" href="{{ route('portfolio') }}">Réalisations</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link @if(request()->routeIs('galerie')) active @endif" href="{{ route('galerie') }}">Galerie</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link @if(request()->routeIs('articles')) active @endif" href="{{ route('articles') }}">Articles</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link @if(request()->routeIs('contact')) active @endif" href="{{ route('contact') }}">Contact</a>
                </li>
            </ul>

            <!-- Boutons d'authentification à droite -->
            <ul class="navbar-nav">
                @auth
                    <li class="nav-item">
                        <a href="{{ route('admindashboard') }}" class="btn btn-light">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="btn btn-outline-light me-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Connexion
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('register') }}" class="btn btn-light">
                            <i class="bi bi-person-plus me-1"></i> S'inscrire
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<style>
    .navbar {
        padding: 0.8rem 1rem;
    }
    .navbar-brand {
        font-size: 1.5rem;
    }
    .nav-link {
        font-weight: 500;
        padding: 0.5rem 1rem;
        transition: all 0.3s ease;
    }
    .nav-link:hover, .nav-link.active {
        transform: translateY(-2px);
    }
    .btn {
        padding: 0.5rem 1.2rem;
        font-weight: 500;
        border-radius: 8px;
    }
</style>
