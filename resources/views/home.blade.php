@extends('layouts.app')

@section('title', 'Accueil - OURCMS')

@section('content')
<!-- Hero Carousel -->
<section class="hero-section">
  <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="{{ asset('assets/images/marvin-meyer-SYTO3xs06fU-unsplash (3).jpg') }}" class="d-block w-100" alt="Développement web" loading="lazy">
        <div class="carousel-caption">
          <h1 class="display-3 fw-bold mb-4">Bienvenue chez <span class="text-primary">OURCMS</span></h1>
          <p class="lead mb-4">Solutions web sur mesure pour votre entreprise</p>
          <a href="{{ route('contact') }}" class="btn btn-primary btn-lg px-4 me-2">Nous contacter</a>
          <a href="{{ route('services') }}" class="btn btn-outline-light btn-lg px-4">Nos services</a>
        </div>
      </div>
      <div class="carousel-item">
        <img src="{{ asset('assets/images/shamin-haky-RIk-i9rXPao-unsplash - Copie.jpg') }}" class="d-block w-100" alt="Design moderne" loading="lazy">
        <div class="carousel-caption">
          <h1 class="display-3 fw-bold mb-4">Design <span class="text-primary">Moderne</span></h1>
          <p class="lead mb-4">Des interfaces élégantes et intuitives</p>
          <a href="{{ route('portfolio') }}" class="btn btn-primary btn-lg px-4">Voir nos réalisations</a>
        </div>
      </div>
      <div class="carousel-item">
        <img src="{{ asset('assets/images/5.jpg') }}" class="d-block w-100" alt="Performance web" loading="lazy">
        <div class="carousel-caption">
          <h1 class="display-3 fw-bold mb-4">Performance <span class="text-primary">Optimale</span></h1>
          <p class="lead mb-4">Des sites rapides et efficaces</p>
          <a href="{{ route('contact') }}" class="btn btn-primary btn-lg px-4">Demander un audit</a>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
</section>

<!-- À propos Section -->
<section id="about" class="py-5 bg-light">
  <div class="container py-5">
    <div class="row align-items-center g-5">
      <!-- Contenu texte à gauche -->
      <div class="col-lg-6 order-lg-1 order-2">
        <h2 class="display-5 fw-bold mb-4">Notre <span class="text-primary">Philosophie</span></h2>
        <p class="lead mb-4">
          Chez OURCMS, nous croyons en des solutions web simples mais puissantes, adaptées à vos besoins spécifiques.
        </p>

        <div class="d-flex mb-4">
          <div class="me-4 text-primary">
            <i class="bi bi-lightning-fill fs-1"></i>
          </div>
          <div>
            <h3 class="h4 fw-bold">Rapidité</h3>
            <p>Des sites optimisés pour des temps de chargement ultra-rapides.</p>
          </div>
        </div>

        <div class="d-flex mb-4">
          <div class="me-4 text-primary">
            <i class="bi bi-shield-lock-fill fs-1"></i>
          </div>
          <div>
            <h3 class="h4 fw-bold">Sécurité</h3>
            <p>Une infrastructure robuste protégeant vos données.</p>
          </div>
        </div>

        <div class="d-flex">
          <div class="me-4 text-primary">
            <i class="bi bi-phone-fill fs-1"></i>
          </div>
          <div>
            <h3 class="h4 fw-bold">Responsive</h3>
            <p>Des designs adaptés à tous les appareils.</p>
          </div>
        </div>
      </div>

      <!-- Image à droite -->
      <div class="col-lg-6 order-lg-2 order-1">
        <img src="{{ asset('assets/images/4.jpg') }}"
             alt="Équipe OURCMS"
             class="img-fluid rounded-3 shadow-lg"
             loading="lazy">
      </div>
    </div>
  </div>
</section>
<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="mb-4">Prêt à démarrer votre projet ?</h2>
        <p class="lead mb-4">Contactez-nous dès aujourd'hui pour une consultation gratuite</p>
        <a href="{{ route('contact') }}" class="btn btn-light btn-lg">Demander un devis</a>
    </div>
</section>

<style>
  /* Hero Section */
  .hero-section {
    position: relative;
  }

  .carousel-item {
    height: 80vh;
    min-height: 600px;
  }

  .carousel-item img {
    height: 1000px;
    object-fit: cover;
    filter: brightness(0.7);
  }

  .carousel-caption {
    bottom: 30%;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
  }

  /* About Section */
  #about {
    background-color: #f8f9fa;
  }

  /* Responsive Adjustments */
  @media (max-width: 768px) {
    .carousel-caption {
      bottom: 20%;
    }

    .carousel-caption h1 {
      font-size: 2.5rem !important;
    }
  }
</style>
@endsection
