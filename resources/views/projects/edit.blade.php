@extends('layouts.app')

@section('title', 'Modifier le projet')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-center fw-bold">✏️ Modifier le projet</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
        @csrf
        @method('PUT')

        <!-- Champ Titre -->
        <div class="mb-3">
            <label for="title" class="form-label fw-semibold">Titre du projet <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $project->title) }}" required>
            @error('title')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Champ URL -->
        <div class="mb-3">
            <label for="url" class="form-label fw-semibold">URL du site <span class="text-danger">*</span></label>
            <input type="url" name="url" class="form-control" value="{{ old('url', $project->url) }}" required placeholder="https://exemple.com">
            @error('url')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Champ Description -->
        <div class="mb-3">
            <label for="description" class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
            <textarea name="description" class="form-control" rows="6" required>{{ old('description', $project->description) }}</textarea>
            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Image actuelle -->
        @if ($project->image)
            <div class="mb-3">
                <label class="form-label d-block fw-semibold">Image actuelle :</label>
                <img src="{{ asset('storage/' . $project->image) }}" class="img-fluid rounded shadow-sm" style="max-height: 200px;" alt="Image actuelle">
            </div>
        @endif

        <!-- Nouvelle image -->
        <div class="mb-3">
            <label for="image" class="form-label fw-semibold">Changer l’image (optionnel)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            @error('image')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Boutons -->
        <div class="d-flex justify-content-between">
            <a href="{{ route('projects.show', $project->id) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Annuler
            </a>
            <button type="submit" class="btn btn-primary">
                💾 Enregistrer les modifications
            </button>
        </div>
    </form>
</div>
@endsection
