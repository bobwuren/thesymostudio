@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="bg-light py-5 text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Nos <span class="text-primary">Réalisations</span></h1>
        <p class="lead text-muted">Découvrez nos projets récents et notre expertise en création de sites web.</p>
    </div>
</section>

<!-- Portfolio Section -->
<section id="portfolio" class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-6">
                <h2 class="fw-bold">Notre Portfolio</h2>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary active" data-filter="all">Tous</button>
                    @if(isset($categories) && $categories->isNotEmpty())
                        @foreach($categories as $category)
                            <button type="button" class="btn btn-outline-primary" data-filter="{{ Str::slug($category->name) }}">{{ $category->name }}</button>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        @if(isset($projects) && $projects->isNotEmpty())
            <div class="row g-4 portfolio-container">
                @foreach($projects as $project)
                    <div class="col-md-4 portfolio-item {{ $project->categories ? Str::slug($project->categories->pluck('name')->join(' ')) : '' }}">
                        <div class="card h-100 shadow-sm">
                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}"
                                     alt="{{ $project->title }}"
                                     class="card-img-top"
                                     loading="lazy">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px">
                                    <i class="bi bi-image text-muted display-4"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    @if($project->categories)
                                        @foreach($project->categories as $category)
                                            <span class="badge bg-primary bg-opacity-10 text-primary">{{ $category->name }}</span>
                                        @endforeach
                                    @endif
                                    <small class="text-muted">{{ $project->created_at->format('m/Y') }}</small>
                                </div>
                                <h5 class="card-title">{{ $project->title }}</h5>
                                <p class="card-text">{{ \Illuminate\Support\Str::limit($project->description, 100) }}</p>
                                @if($project->url)
                                    <a href="{{ $project->url }}" target="_blank" class="btn btn-outline-primary btn-sm">Voir le projet</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-folder-x text-muted display-4 mb-3"></i>
                <p class="text-muted">Aucun projet à afficher pour le moment.</p>
            </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="mb-4">Vous avez un projet similaire ?</h2>
        <p class="lead mb-4">Contactez-nous pour discuter de votre besoin</p>
        <a href="{{ route('contact') }}" class="btn btn-light btn-lg">Nous contacter</a>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filtrage du portfolio
    const filterButtons = document.querySelectorAll('[data-filter]');
    const portfolioItems = document.querySelectorAll('.portfolio-item');

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Active le bouton sélectionné
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            const filterValue = this.getAttribute('data-filter');

            portfolioItems.forEach(item => {
                if (filterValue === 'all' || item.classList.contains(filterValue)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // Animation des éléments du portfolio
    const portfolioContainer = document.querySelector('.portfolio-container');
    if (portfolioContainer) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.portfolio-item').forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(item);
        });
    }
});
</script>

<style>
    .portfolio-item {
        margin-bottom: 30px;
        transition: all 0.3s ease;
    }

    .portfolio-item:hover {
        transform: translateY(-5px);
    }

    .portfolio-item .card {
        overflow: hidden;
    }

    .portfolio-item .card-img-top {
        transition: transform 0.5s ease;
    }

    .portfolio-item:hover .card-img-top {
        transform: scale(1.05);
    }
</style>
@endsection
