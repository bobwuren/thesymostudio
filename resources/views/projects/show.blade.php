@extends('layouts.app')

@section('content')
<div class="container py-5">
    <article>
        <h1 class="mb-3 fw-bold">{{ $project->title }}</h1>

        <p class="text-muted fst-italic mb-4">
            Publié le {{ $project->created_at ? $project->created_at->format('d/m/Y') : 'Date inconnue' }}
            @if($project->user)
                par {{ $project->user->name }}
            @else
                par Anonyme
            @endif
        </p>

        @if ($project->url)
            <p class="mb-4">
                <strong>Site en ligne :</strong>
                <a href="{{ $project->url }}" target="_blank" rel="noopener noreferrer" class="text-primary">
                    {{ $project->url }}
                </a>
            </p>
        @endif

        @if ($project->image)
            <figure class="mb-4 text-center">
                <img src="{{ asset('storage/' . $project->image) }}"
                     alt="Capture du projet {{ $project->title }}"
                     class="img-fluid rounded shadow-sm">
            </figure>
        @endif

        <div class="mb-5" style="white-space: pre-line; font-size: 1.125rem; line-height: 1.7;">
            {!! nl2br(e($project->description)) !!}
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Retour à l'accueil
            </a>

            @can('update', $project)
                <div class="d-flex gap-2">
                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                    <form action="{{ route('projects.destroy', $project) }}" method="POST"
                          onsubmit="return confirm('Confirmer la suppression de ce projet ?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            @endcan
        </div>
    </article>
</div>
@endsection
