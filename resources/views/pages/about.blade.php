@extends('layouts.app')

@section('title', 'À propos - OURCMS')

@section('content')
<!-- Hero Section -->
<section class="bg-light py-5 text-center" aria-labelledby="page-title">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 id="page-title" class="display-4 fw-bold mb-4">À propos <span class="text-primary">de OURCMS</span></h1>
                <p class="lead">Découvrez l'équipe et les valeurs qui font de notre solution un choix d'exception</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Story Section -->
<section class="py-5" aria-labelledby="our-story-heading">
    <div class="container">
        <div class="row align-items-center g-4">
            <!-- Image -->
            <div class="col-lg-6 order-lg-2 mb-4 mb-lg-0">
                <img src="{{ asset('assets/images/1.jpg') }}"
                     alt="L'équipe OURCMS travaillant ensemble"
                     class="img-fluid rounded-3 shadow-lg"
                     loading="lazy">
            </div>

            <!-- Content -->
            <div class="col-lg-6 order-lg-1">
                <h2 id="our-story-heading" class="fw-bold mb-4">Notre histoire</h2>
                <p class="lead text-primary mb-4">
                    Fondé en 2023, OURCMS révolutionne la création de sites web statiques.
                </p>
                <p class="mb-4">Face à la complexité des CMS traditionnels, nous avons développé une solution légère, performante et sécurisée, spécialement conçue pour les sites vitrines et institutionnels.</p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100 hover-scale">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary bg-opacity-10 text-primary p-2 rounded me-3">
                                        <i class="bi bi-lightning-charge-fill fs-4" aria-hidden="true"></i>
                                    </div>
                                    <h3 class="h5 mb-0">Performance</h3>
                                </div>
                                <p class="text-muted mb-0">Temps de chargement réduits de 60% en moyenne</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100 hover-scale">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary bg-opacity-10 text-primary p-2 rounded me-3">
                                        <i class="bi bi-shield-lock-fill fs-4" aria-hidden="true"></i>
                                    </div>
                                    <h3 class="h5 mb-0">Sécurité</h3>
                                </div>
                                <p class="text-muted mb-0">Aucune vulnérabilité critique depuis notre lancement</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-5 bg-light" aria-labelledby="team-heading">
    <div class="container">
        <div class="text-center mb-5">
            <h2 id="team-heading" class="fw-bold">Rencontrez notre équipe</h2>
            <p class="lead text-muted">Des experts passionnés à votre service</p>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Team Member 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden hover-scale">
                    <div class="card-img-top team-member-img"
                         style="background-image: url('https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80')"
                         aria-label="Photo de Jean Dupont">
                    </div>
                    <div class="card-body text-center px-4 py-4">
                        <h3 class="h5 card-title">Jean Dupont</h3>
                        <p class="text-primary fw-bold mb-3">Fondateur & CTO</p>
                        <p class="card-text mb-4">Expert en architecture web avec 10 ans d'expérience dans le développement haute performance.</p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="text-primary" aria-label="Profil LinkedIn de Jean Dupont">
                                <i class="bi bi-linkedin fs-5"></i>
                            </a>
                            <a href="#" class="text-primary" aria-label="Profil GitHub de Jean Dupont">
                                <i class="bi bi-github fs-5"></i>
                            </a>
                            <a href="#" class="text-primary" aria-label="Profil Twitter de Jean Dupont">
                                <i class="bi bi-twitter fs-5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden hover-scale">
                    <div class="card-img-top team-member-img"
                         style="background-image: url('https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=688&q=80')"
                         aria-label="Photo de Marie Martin">
                    </div>
                    <div class="card-body text-center px-4 py-4">
                        <h3 class="h5 card-title">Marie Martin</h3>
                        <p class="text-primary fw-bold mb-3">Lead Designer</p>
                        <p class="card-text mb-4">Spécialiste en expérience utilisateur et interfaces modernes, elle donne vie à vos projets.</p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="text-primary" aria-label="Profil LinkedIn de Marie Martin">
                                <i class="bi bi-linkedin fs-5"></i>
                            </a>
                            <a href="#" class="text-primary" aria-label="Profil Dribbble de Marie Martin">
                                <i class="bi bi-dribbble fs-5"></i>
                            </a>
                            <a href="#" class="text-primary" aria-label="Profil Behance de Marie Martin">
                                <i class="bi bi-behance fs-5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden hover-scale">
                    <div class="card-img-top team-member-img"
                         style="background-image: url('https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80')"
                         aria-label="Photo de Thomas Leroy">
                    </div>
                    <div class="card-body text-center px-4 py-4">
                        <h3 class="h5 card-title">Thomas Leroy</h3>
                        <p class="text-primary fw-bold mb-3">Développeur Front-end</p>
                        <p class="card-text mb-4">Expert en frameworks modernes, il optimise chaque ligne de code pour des performances maximales.</p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="text-primary" aria-label="Profil LinkedIn de Thomas Leroy">
                                <i class="bi bi-linkedin fs-5"></i>
                            </a>
                            <a href="#" class="text-primary" aria-label="Profil GitHub de Thomas Leroy">
                                <i class="bi bi-github fs-5"></i>
                            </a>
                            <a href="#" class="text-primary" aria-label="Profil Stack Overflow de Thomas Leroy">
                                <i class="bi bi-stack-overflow fs-5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-5" aria-labelledby="values-heading">
    <div class="container">
        <div class="text-center mb-5">
            <h2 id="values-heading" class="fw-bold">Nos valeurs fondamentales</h2>
            <p class="lead text-muted">Ce qui nous guide au quotidien</p>
        </div>

        <div class="row g-4">
            <!-- Value 1 -->
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 hover-scale">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-inline-flex mb-4" aria-hidden="true">
                            <i class="bi bi-speedometer2 fs-2"></i>
                        </div>
                        <h3 class="h5 mb-3">Performance</h3>
                        <p class="text-muted mb-0">Nous optimisons chaque aspect pour des résultats exceptionnels.</p>
                    </div>
                </div>
            </div>

            <!-- Value 2 -->
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 hover-scale">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-inline-flex mb-4" aria-hidden="true">
                            <i class="bi bi-shield-check fs-2"></i>
                        </div>
                        <h3 class="h5 mb-3">Sécurité</h3>
                        <p class="text-muted mb-0">Vos données sont protégées par des standards industriels stricts.</p>
                    </div>
                </div>
            </div>

            <!-- Value 3 -->
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 hover-scale">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-inline-flex mb-4" aria-hidden="true">
                            <i class="bi bi-people fs-2"></i>
                        </div>
                        <h3 class="h5 mb-3">Collaboration</h3>
                        <p class="text-muted mb-0">Nous travaillons main dans la main avec nos clients.</p>
                    </div>
                </div>
            </div>

            <!-- Value 4 -->
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 hover-scale">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-inline-flex mb-4" aria-hidden="true">
                            <i class="bi bi-lightbulb fs-2"></i>
                        </div>
                        <h3 class="h5 mb-3">Innovation</h3>
                        <p class="text-muted mb-0">Nous repoussons constamment les limites du possible.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .team-member-img {
        height: 250px;
        background-size: cover;
        background-position: center;
        transition: transform 0.3s ease;
    }

    .hover-scale {
        transition: all 0.3s ease;
    }

    .hover-scale:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }

    .hover-scale:hover .team-member-img {
        transform: scale(1.03);
    }

    .bg-primary {
        background-color: #0d6efd !important;
    }

    .text-primary {
        color: #0d6efd !important;
    }

    @media (max-width: 768px) {
        .team-member-img {
            height: 200px;
        }

        .display-4 {
            font-size: 2.5rem;
        }
    }
</style>
@endsection
