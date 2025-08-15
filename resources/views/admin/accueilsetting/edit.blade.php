@extends('admin.adminlayout.admin')

@section('title', 'Modifier la Page d\'Accueil')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Modifier le contenu de la page d'Accueil</h1>
        <p class="mb-4">Gérez ici les textes et images de votre page principale.</p>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        {{-- Le formulaire doit avoir l'attribut enctype pour l'upload de fichiers --}}
        <form action="{{ route('admin.accueilsetting.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- === CARTE : Section Principale (Hero) === --}}
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-custom">Section d'Accueil (Bannière)</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="hero_title" class="form-label">Titre Principal</label>
                        <input type="text" class="form-control" id="hero_title" name="hero_title"
                               value="{{ old('hero_title', $homePage->hero_title ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label for="hero_subtitle" class="form-label">Sous-titre / Slogan</label>
                        <textarea class="form-control" id="hero_subtitle" name="hero_subtitle" rows="3">{{ old('hero_subtitle', $homePage->hero_subtitle ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="hero_background_image" class="form-label">Image de fond de la bannière</label>
                        <input class="form-control" type="file" id="hero_background_image" name="hero_background_image">
                        <small class="form-text text-muted">Laissez vide pour ne pas changer l'image actuelle.</small>
                    </div>

                    @if($accueilsetting->hero_background_image)
                       <div class="mb-3">
                           <p>Image de fond actuelle :</p>
                           <img src="{{ Storage::url($accueilsetting->hero_background_image) }}" alt="Image de bannière actuelle" style="max-width: 200px; border-radius: 5px; border: 1px solid #ddd;">
                       </div>
                    @endif

                    <hr> {{-- Séparateur visuel --}}

                    {{-- =============================================== --}}
                    {{-- === NOUVEAU CHAMP POUR LE LOGO === --}}
                    {{-- =============================================== --}}
                    <div class="mb-3">
                        <label for="hero_logo" class="form-label">Logo de la section</label>
                        <input class="form-control" type="file" id="hero_logo" name="hero_logo">
                        <small class="form-text text-muted">Format recommandé : PNG ou SVG. Laissez vide pour ne pas changer.</small>
                    </div>

                    @if($accueilsetting->hero_logo)
                       <div class="mb-3">
                           <p>Logo actuel :</p>
                           <img src="{{ Storage::url($accueilsetting->hero_logo) }}" alt="Logo actuel" style="max-height: 80px; background: #f8f9fa; padding: 10px; border-radius: 5px;">
                       </div>
                    @endif
                </div>
            </div>

            {{-- === CARTE : Section "À Propos" === --}}
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-custom">Section "À Propos"</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="about_title" class="form-label">Titre de la section</label>
                        <input type="text" class="form-control" id="about_title" name="about_title"
                               value="{{ old('about_title', $homePage->about_title ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label for="about_description" class="form-label">Texte de la section</label>
                        <textarea class="form-control" id="about_description" name="about_description" rows="5">{{ old('about_description', $homePage->about_description ?? '') }}</textarea>
                    </div>

                    <hr> {{-- Séparateur visuel --}}

                    {{-- =============================================== --}}
                    {{-- === NOUVEAU CHAMP POUR LE FOND "À PROPOS" === --}}
                    {{-- =============================================== --}}
                    <div class="mb-3">
                        <label for="about_background_image" class="form-label">Image de fond de la section</label>
                        <input class="form-control" type="file" id="about_background_image" name="about_background_image">
                        <small class="form-text text-muted">Laissez vide pour ne pas changer.</small>
                    </div>

                    @if($accueilsetting->about_background_image)
                       <div class="mb-3">
                           <p>Image de fond actuelle :</p>
                           <img src="{{ Storage::url($accueilsetting->about_background_image) }}" alt="Image de fond actuelle" style="max-width: 200px; border-radius: 5px; border: 1px solid #ddd;">
                       </div>
                    @endif
                </div>
            </div>

            <button type="submit" class="btn btn-custom btn-lg">Enregistrer les modifications</button>
        </form>
    </div>
@endsection
