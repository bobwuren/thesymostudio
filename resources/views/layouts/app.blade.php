<<<<<<< HEAD
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
=======
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'OURCMS'))</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Styles -->
    <style>
        html {
            scroll-behavior: smooth;
        }
        #apropos, #services, #portfolio, #blog, #contact, #articles {
            scroll-margin-top: 80px;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .article-card {
            transition: transform 0.3s ease;
        }
        .article-card:hover {
            transform: translateY(-5px);
        }
        .dropdown-item:active {
            background-color: #0d6efd;
            color: white;
        }
    </style>

    @stack('styles')
</head>
<body>
    <div id="app" class="d-flex flex-column min-vh-100">
        <!-- Header -->
        <header class="bg-white border-bottom shadow-sm">
            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-light bg-white">
                    <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">
                        {{ config('app.name', 'OURCMS') }}
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="mainNav">
                        <ul class="navbar-nav ms-auto align-items-lg-center">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Accueil</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#services">Services</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#realisations">Réalisations</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#articles">Articles</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#contact">Contact</a>
                            </li>

                            <!-- Auth Buttons -->
                            @auth
                                <li class="nav-item dropdown ms-lg-3">
                                    <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        {{ Auth::user()->name }}
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('logout') }}"
                                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                                            </a>
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                                @csrf
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                            @else
                                <li class="nav-item ms-lg-3">
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary">Se connecter</a>
                                </li>
                                <li class="nav-item ms-lg-2">
                                    <a href="{{ route('register') }}" class="btn btn-primary">Créer un compte</a>
                                </li>
                            @endauth
                        </ul>
                    </div>
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main class="py-4 flex-grow-1">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-dark text-white mt-auto">
            <div class="container py-4">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <h5 class="text-uppercase">OURCMS</h5>
                        <p>Plateforme de création de sites statiques modernes et performants.</p>
                        <div class="mt-3">
                            <a href="#" class="text-white me-3"><i class="bi bi-facebook fs-5"></i></a>
                            <a href="#" class="text-white me-3"><i class="bi bi-twitter fs-5"></i></a>
                            <a href="#" class="text-white me-3"><i class="bi bi-instagram fs-5"></i></a>
                            <a href="#" class="text-white"><i class="bi bi-linkedin fs-5"></i></a>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <h5 class="text-uppercase">Liens utiles</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="{{ url('/') }}" class="text-white text-decoration-none">Accueil</a></li>
                            <li class="mb-2"><a href="#services" class="text-white text-decoration-none">Services</a></li>
                            <li class="mb-2"><a href="#realisations" class="text-white text-decoration-none">Réalisations</a></li>
                            <li class="mb-2"><a href="#articles" class="text-white text-decoration-none">Articles</a></li>
                            <li class="mb-2"><a href="#contact" class="text-white text-decoration-none">Contact</a></li>
                            @guest
                                <li class="mb-2"><a href="{{ route('login') }}" class="text-white text-decoration-none">Espace client</a></li>
                            @endguest
                        </ul>
                    </div>

                    <div class="col-md-4 mb-3">
                        <h5 class="text-uppercase">Contact</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-envelope me-2"></i>laboumarcleon@gmail.com</li>
                            <li class="mb-2"><i class="bi bi-phone me-2"></i>+228 91 27 36 39</li>
                            <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>Lomé, TOGO</li>
                        </ul>
                        <div class="mt-3">
                            <a href="#contact" class="btn btn-outline-light btn-sm">Nous contacter</a>
                        </div>
                    </div>
                </div>

                <hr class="border-secondary">

                <div class="text-center small">
                    &copy; {{ date('Y') }} OURCMS. Tous droits réservés.
                    <span class="mx-2">•</span>
                    <a href="#" class="text-white text-decoration-none">Mentions légales</a>
                    <span class="mx-2">•</span>
                    <a href="#" class="text-white text-decoration-none">Politique de confidentialité</a>
                </div>
            </div>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Scripts -->
    <script>
        // Active les tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        });
    </script>

    @stack('scripts')
</body>
>>>>>>> secondaire/marco
</html>
