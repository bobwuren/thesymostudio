<header class="bg-white border-bottom shadow-sm sticky-top">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
            <a class="navbar-brand fw-bold text-primary d-flex align-items-center" href="{{ url('/') }}">
                <i class="bi bi-code-slash me-2"></i>
                {{ config('app.name', 'OURCMS') }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <!-- Menu centré -->
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item px-2">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Accueil</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ route('about') }}">À propos</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link {{ request()->is('services') ? 'active' : '' }}" href="{{ route('services') }}">Services</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link {{ request()->is('portfolio') ? 'active' : '' }}" href="{{ route('portfolio') }}">Réalisations</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link {{ request()->is('galerie') ? 'active' : '' }}" href="{{ route('galerie') }}">Galerie</a>
                    </li>
                    <li class="nav-item px-2">
                        <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>

                <!-- Partie utilisateur à droite -->
                <ul class="navbar-nav">
                    @auth
                    <li class="nav-item dropdown" id="userDropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center position-relative p-0" href="#"
                           id="navbarDropdownMenu" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false"
                           data-bs-auto-close="outside"
                           style="outline: none !important; box-shadow: none !important;">
                            <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=random' }}"
                                 class="rounded-circle me-2" width="32" height="32"
                                 alt="{{ Auth::user()->name }}">
                            <span class="d-none d-md-inline position-relative hover-underline" style="outline: none !important;">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="navbarDropdownMenu">
                            <li>
                                <div class="dropdown-header px-3 py-2 text-muted small">
                                    Connecté en tant que<br>
                                    <strong>{{ Auth::user()->email }}</strong>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider my-1 mx-3"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2 px-3" href="{{ route('dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2 px-3" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-person me-2 text-primary"></i>Mon profil
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1 mx-3"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2 px-3 text-danger" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                    @endauth
                </ul>
            </div>
        </nav>
    </div>
</header>


<style>
    .nav-link {
        position: relative;
        padding: 0.5rem 1rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .nav-link.active {
        color: var(--bs-primary) !important;
    }
    .nav-link:hover:not(.active) {
        transform: translateY(-2px);
    }
    .nav-link.active:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 1rem;
        right: 1rem;
        height: 2px;
        background-color: var(--bs-primary);
    }
</style>
