@php($hideSidebar = true)
{{-- @extends('admin.adminlayout.admin') --}}


@extends('admin.adminlayout.admin')

@section('title', 'Personnalisation du Site')

@section('content')
    <div class="page-header mb-4">
        <h1>Personnalisation de l'Apparence</h1>
        <p class="lead">Modifiez ici le style, les couleurs et les images de votre site vitrine.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    {{--
        NOTE IMPORTANTE : On ajoute enctype="multipart/form-data"
        pour permettre l'envoi de fichiers (logo, images).
    --}}
    <form action="{{ route('admin.adminsetting.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') {{-- On utilise la méthode PUT pour la mise à jour --}}


        <div class="card mb-4">
            <div class="card-header">
                <h4>Apparence Générale & Couleurs</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="primary_color" class="form-label">Couleur Principale</label>
                        <input type="color" class="form-control form-control-color" id="primary_color" name="primary_color"
                               value="{{ old('primary_color', $settings->primary_color ?? '#4e73df') }}" title="Choisissez une couleur">
                        <small class="form-text text-muted">Utilisée pour les boutons, liens et éléments importants.</small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="background_color" class="form-label">Couleur de Fond</label>
                        <input type="color" class="form-control form-control-color" id="background_color" name="background_color"
                               value="{{ old('background_color', $settings->background_color ?? '#f8f9fc') }}" title="Choisissez une couleur">
                        <small class="form-text text-muted">Couleur de fond générale du site.</small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="text_color" class="form-label">Couleur du Texte</label>
                        <input type="color" class="form-control form-control-color" id="text_color" name="text_color"
                               value="{{ old('text_color', $settings->text_color ?? '#5a5c69') }}" title="Choisissez une couleur">
                        <small class="form-text text-muted">Couleur par défaut du texte des paragraphes.</small>
                    </div>
                </div>
            </div>
        </div>


        <div class="card mb-4">
            <div class="card-header">
                <h4>Identité Visuelle (Logo & Favicon)</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="logo" class="form-label">Logo du Site</label>
                        <input class="form-control" type="file" id="logo" name="logo">
                        <small class="form-text text-muted">Format recommandé : PNG transparent, hauteur max 80px.</small>
                        @if($settings->logo)
                            <div class="mt-2">
                                <p>Logo actuel :</p>
                                <img src="{{ Storage::url($settings->logo) }}" alt="Logo actuel" style="max-height: 60px; background-color: #ddd; padding: 5px; border-radius: 3px;">
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="favicon" class="form-label">Favicon</label>
                        <input class="form-control" type="file" id="favicon" name="favicon">
                        <small class="form-text text-muted">Icône de l'onglet du navigateur. Format : .ico ou .png (32x32px).</small>
                        @if($settings->favicon)
                            <div class="mt-2">
                                <p>Favicon actuel :</p>
                                <img src="{{ Storage::url($settings->favicon) }}" alt="Favicon actuel" style="max-height: 32px;">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>


        <div class="card mb-4">
            <div class="card-header">
                <h4>Bannière Principale (Hero Section)</h4>
            </div>
            <div class="card-body">
                 <div class="mb-3">
                    <label for="hero_background" class="form-label">Image de fond de la bannière</label>
                    <input class="form-control" type="file" id="hero_background" name="hero_background">
                     @if($settings->hero_background)
                        <div class="mt-2">
                            <p>Image actuelle :</p>
                            <img src="{{ Storage::url($settings->hero_background) }}" alt="Image de bannière actuelle" style="max-width: 200px; border-radius: 5px;">
                        </div>
                    @endif
                </div>
                <div class="mb-3">
                    <label for="hero_title" class="form-label">Titre principal de la bannière</label>
                    <input type="text" class="form-control" id="hero_title" name="hero_title"
                           value="{{ old('hero_title', $settings->hero_title ?? '') }}">
                </div>
                <div class="mb-3">
                    <label for="hero_subtitle" class="form-label">Sous-titre / Slogan</label>
                    <textarea class="form-control" id="hero_subtitle" name="hero_subtitle" rows="3">{{ old('hero_subtitle', $settings->hero_subtitle ?? '') }}</textarea>
                </div>
            </div>
        </div>


        <button type="submit" class="btn btn-custom btn-lg">Enregistrer les modifications</button>
    </form>
@endsection
