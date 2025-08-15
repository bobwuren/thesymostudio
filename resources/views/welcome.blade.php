<<<<<<< HEAD
<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>
    <h1>Hello World</h1>
    <a href="/dashboard">Dashboard</a>
</body>
</html>
=======
@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="bg-light py-5 text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Bienvenue chez <span class="text-primary">OURCMS</span></h1>
        <p class="lead text-muted">Nous créons pour vous des sites web statiques modernes, performants et faciles à gérer.</p>

        <div class="mb-4">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Tableau de bord</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg me-3">Se connecter</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Créer un compte</a>
            @endauth
        </div>

        <div class="d-flex justify-content-center gap-3">
            <a href="#services" class="btn btn-primary btn-lg">Nos services</a>
            <a href="#contact" class="btn btn-outline-primary btn-lg">Nous contacter</a>
        </div>
    </div>
</section>

<!-- À propos Section -->
<section id="apropos" class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
                     alt="Équipe OURCMS"
                     class="img-fluid rounded shadow" loading="lazy">
            </div>
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Qui sommes-nous ?</h2>
                <p class="lead mb-4">
                    OURCMS est une agence spécialisée dans la création de sites web statiques modernes, performants et sécurisés.
                </p>

                <div class="mb-4">
                    <div class="d-flex mb-3">
                        <div class="me-4 text-primary">
                            <i class="bi bi-rocket-fill fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Notre mission</h5>
                            <p class="mb-0">Fournir des solutions web légères et rapides qui répondent aux besoins spécifiques de nos clients.</p>
                        </div>
                    </div>

                    <div class="d-flex mb-3">
                        <div class="me-4 text-primary">
                            <i class="bi bi-eye-fill fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Notre vision</h5>
                            <p class="mb-0">Révolutionner le marché des CMS en proposant une alternative simple et efficace aux solutions surchargées.</p>
                        </div>
                    </div>

                    <div class="d-flex">
                        <div class="me-4 text-primary">
                            <i class="bi bi-heart-fill fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Nos valeurs</h5>
                            <p class="mb-0">Simplicité, Performance, Sécurité et Satisfaction client sont au cœur de notre démarche.</p>
                        </div>
                    </div>
                </div>

                <div class="row g-2 mt-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center bg-light p-3 rounded">
                            <div class="bg-primary bg-opacity-10 text-primary p-2 rounded me-3">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">Équipe expérimentée</h6>
                                <small class="text-muted">+5 ans d'expertise</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center bg-light p-3 rounded">
                            <div class="bg-primary bg-opacity-10 text-primary p-2 rounded me-3">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">Projets réussis</h6>
                                <small class="text-muted">+100 clients satisfaits</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="row g-4 mt-5 text-center">
            <div class="col-md-3 col-6">
                <div class="p-4 border rounded">
                    <h3 class="text-primary fw-bold">+100</h3>
                    <p class="mb-0">Projets réalisés</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-4 border rounded">
                    <h3 class="text-primary fw-bold">5+</h3>
                    <p class="mb-0">Ans d'expérience</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-4 border rounded">
                    <h3 class="text-primary fw-bold">24/7</h3>
                    <p class="mb-0">Support client</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-4 border rounded">
                    <h3 class="text-primary fw-bold">100%</h3>
                    <p class="mb-0">Clients satisfaits</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="py-5 bg-light">
    <div class="container">
        <h2 class="mb-4 text-center">Nos services</h2>
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-code-slash display-4 text-primary mb-3"></i>
                        <h5>Création de sites statiques</h5>
                        <p>Sites légers, rapides, sécurisés, parfaitement adaptés à vos besoins.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-cloud-upload display-4 text-primary mb-3"></i>
                        <h5>Hébergement fiable</h5>
                        <p>Nous proposons un hébergement optimisé pour vos sites statiques.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-gear display-4 text-primary mb-3"></i>
                        <h5>Maintenance & Support</h5>
                        <p>Un accompagnement personnalisé pour faire évoluer vos sites en toute sérénité.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-3">
            <a href="#contact" class="btn btn-primary">Demander un devis</a>
        </div>
    </div>
</section>

<!-- Réalisations Section -->
<section id="realisations" class="py-5">
    <div class="container">
        <h2 class="mb-4 text-center">Nos réalisations</h2>
        <p class="text-center text-muted mb-4">Découvrez quelques-uns de nos projets récents</p>

        @if(isset($projects) && $projects->isNotEmpty())
            <div class="row g-4">
                @foreach($projects as $project)
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm article-card">
                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}"
                                     alt="{{ $project->title }}"
                                     class="card-img-top"
                                     loading="lazy">
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $project->title }}</h5>
                                <p class="card-text flex-grow-1">{{ \Illuminate\Support\Str::limit($project->description, 100) }}</p>
                                @if($project->url)
                                    <a href="{{ $project->url }}" target="_blank" class="btn btn-outline-primary btn-sm mt-auto align-self-start">Voir le projet</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-4">
                <i class="bi bi-folder-x text-muted display-4 mb-3"></i>
                <p class="text-muted">Aucune réalisation à afficher pour le moment.</p>
            </div>
        @endif
    </div>
</section>

<!-- Articles Section -->
<section id="articles" class="py-5 bg-light">
    <div class="container">
        <h2 class="mb-4 text-center">Nos derniers articles</h2>
        <p class="text-center text-muted mb-4">Découvrez nos conseils et actualités</p>

        @if(isset($articles) && $articles->isNotEmpty())
            <div class="row g-4">
                @foreach($articles as $article)
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm article-card">
                            @if($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}"
                                     alt="{{ $article->title }}"
                                     class="card-img-top"
                                     loading="lazy">
                            @endif
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between small text-muted mb-2">
                                    <span>{{ $article->created_at->format('d/m/Y') }}</span>
                                    @if($article->category)
                                        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $article->category->name }}</span>
                                    @endif
                                </div>
                                <h5 class="card-title">{{ $article->title }}</h5>
                                <p class="card-text flex-grow-1">{{ \Illuminate\Support\Str::limit($article->excerpt, 120) }}</p>
                                <a href="#" class="btn btn-outline-primary btn-sm mt-auto align-self-start">Lire l'article</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-4">
                <i class="bi bi-journal-x text-muted display-4 mb-3"></i>
                <p class="text-muted">Aucun article à afficher pour le moment.</p>
            </div>
        @endif
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center mb-5">
                <h2 class="fw-bold mb-3">Contactez-nous</h2>
                <p class="lead text-muted">Une question ? Un projet ? Nous sommes à votre écoute.</p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-envelope-fill text-primary display-4 mb-3"></i>
                        <h5>Email</h5>
                        <a href="mailto:contact@ourcms.com" class="text-decoration-none">laboumarcleon@gmail.com</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-telephone-fill text-primary display-4 mb-3"></i>
                        <h5>Téléphone</h5>
                        <a href="tel:+2250123456789" class="text-decoration-none">+228 91 27 36 39</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-geo-alt-fill text-primary display-4 mb-3"></i>
                        <h5>Adresse</h5>
                        <p class="mb-0">Lomé, TOGO</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center mt-5">
            <div class="col-lg-8">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST" class="bg-white p-4 rounded shadow-sm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" required value="{{ old('name') }}" placeholder="Votre nom">
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" class="form-control" required value="{{ old('email') }}" placeholder="exemple@mail.com">
                        </div>
                        <div class="col-12">
                            <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea name="message" id="message" class="form-control" rows="5" required placeholder="Votre message...">{{ old('message') }}</textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary w-100 py-2">
                                <i class="bi bi-send-fill me-2"></i>Envoyer le message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
>>>>>>> secondaire/marco
