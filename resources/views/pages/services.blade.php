@extends('layouts.app')

@section('content')
<section class="py-5 bg-light">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Nos <span class="text-primary">Services</span></h1>
        <p class="lead text-muted">Découvrez notre gamme complète de services pour votre présence en ligne</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-inline-block mb-4">
                            <i class="bi bi-code-slash fs-1"></i>
                        </div>
                        <h3>Création de sites statiques</h3>
                        <p class="text-muted">Des sites web légers, rapides et sécurisés, parfaitement adaptés à vos besoins.</p>
                        <ul class="list-unstyled text-start mb-4">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Design personnalisé</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Optimisation SEO</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Intégration responsive</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Formulaire de contact</li>
                        </ul>
                        <div class="mt-auto">
                            <p class="h4 text-primary fw-bold">À partir de 990€</p>
                             <a href="{{ route('contact') }}" class="btn btn-primary mt-3">Demander un devis</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-inline-block mb-4">
                            <i class="bi bi-cloud-upload fs-1"></i>
                        </div>
                        <h3>Hébergement & Maintenance</h3>
                        <p class="text-muted">Une solution clé en main pour héberger et maintenir votre site en parfait état.</p>
                        <ul class="list-unstyled text-start mb-4">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Hébergement haute performance</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Sauvegardes automatiques</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Mises à jour de sécurité</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Support technique</li>
                        </ul>
                        <div class="mt-auto">
                            <p class="h4 text-primary fw-bold">À partir de 29€/mois</p>
                             <a href="{{ route('contact') }}" class="btn btn-primary mt-3">Demander un devis</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-inline-block mb-4">
                            <i class="bi bi-pencil-square fs-1"></i>
                        </div>
                        <h3>Refonte de site</h3>
                        <p class="text-muted">Modernisez votre site existant pour améliorer ses performances et son design.</p>
                        <ul class="list-unstyled text-start mb-4">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Audit complet</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Nouveau design</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Optimisation des performances</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Migration sécurisée</li>
                        </ul>
                        <div class="mt-auto">
                            <p class="h4 text-primary fw-bold">Sur devis</p>
                            <a href="{{ route('contact') }}" class="btn btn-primary mt-3">Demander un devis</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="fw-bold mb-4">Notre processus de création</h2>
                <div class="process-step mb-4">
                    <div class="d-flex">
                        <div class="me-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <span class="h4 mb-0">1</span>
                            </div>
                        </div>
                        <div>
                            <h5>Consultation initiale</h5>
                            <p class="text-muted">Nous discutons de vos besoins, objectifs et exigences pour comprendre parfaitement votre projet.</p>
                        </div>
                    </div>
                </div>

                <div class="process-step mb-4">
                    <div class="d-flex">
                        <div class="me-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <span class="h4 mb-0">2</span>
                            </div>
                        </div>
                        <div>
                            <h5>Conception & Validation</h5>
                            <p class="text-muted">Nous créons des maquettes et prototypes que nous affinons avec vous jusqu'à satisfaction.</p>
                        </div>
                    </div>
                </div>

                <div class="process-step mb-4">
                    <div class="d-flex">
                        <div class="me-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <span class="h4 mb-0">3</span>
                            </div>
                        </div>
                        <div>
                            <h5>Développement</h5>
                            <p class="text-muted">Notre équipe développe votre site avec les technologies les plus adaptées à vos besoins.</p>
                        </div>
                    </div>
                </div>

                <div class="process-step">
                    <div class="d-flex">
                        <div class="me-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <span class="h4 mb-0">4</span>
                            </div>
                        </div>
                        <div>
                            <h5>Livraison & Formation</h5>
                            <p class="text-muted">Nous livrons votre site et vous formons à son utilisation pour une autonomie complète.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <img src="{{ asset('assets/images/3.jpg') }}"
                     alt="Processus de travail"
                     class="img-fluid rounded shadow" loading="lazy">
            </div>
        </div>
    </div>
</section>

@endsection
