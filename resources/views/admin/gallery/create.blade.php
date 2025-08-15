@extends('admin.adminlayout.admin')

@section('title', 'Ajouter une Image à la Galerie')

@section('content')
<div class="container-fluid">
    {{-- En-tête de la page --}}
    <h1 class="h3 mb-2 text-gray-800">Ajouter une Image</h1>
    <p class="mb-4">Uploadez une nouvelle image pour l'ajouter à votre galerie publique.</p>

    {{-- Carte contenant le formulaire --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-custom">Nouvelle Image</h6>
        </div>
        <div class="card-body">

            {{-- Affichage des erreurs de validation --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Champ pour le Titre --}}
                <div class="mb-3">
                    <label for="title" class="form-label">Titre de l'image</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
                </div>

                {{-- Champ pour le Fichier Image --}}
                <div class="mb-3">
                    <label for="image" class="form-label">Fichier image</label>
                    <input type="file" name="image" id="image" class="form-control" required>
                    <small class="form-text text-muted">Formats acceptés : jpg, png, gif, webp. Taille max : 4MB.</small>
                </div>

                {{-- Champ pour le Texte Alternatif --}}
                <div class="mb-3">
                    <label for="alt_text" class="form-label">Texte alternatif (Optionnel)</label>
                    <input type="text" name="alt_text" id="alt_text" class="form-control" value="{{ old('alt_text') }}">
                    <small class="form-text text-muted">Texte descriptif pour le SEO et l'accessibilité.</small>
                </div>

                {{-- Champ pour l'Ordre d'Affichage --}}
                <div class="mb-3">
                    <label for="display_order" class="form-label">Ordre d'affichage</label>
                    <input type="number" name="display_order" id="display_order" class="form-control" value="{{ old('display_order', 0) }}" style="width: 120px;">
                    <small class="form-text text-muted">Les images s'afficheront par ordre croissant (0, 1, 2...).</small>
                </div>

                <button type="submit" class="btn btn-custom$">Ajouter à la galerie</button>
            </form>
        </div>
    </div>
</div>
@endsection
