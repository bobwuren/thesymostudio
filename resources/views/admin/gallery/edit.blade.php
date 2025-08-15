@extends('admin.adminlayout.admin')

@section('title', 'Modifier une Image')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Modifier : {{ $galleryImage->title }}</h1>
    <p class="mb-4">Mettez à jour les informations de cette image de la galerie.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-custom">Détails de l'image</h6>
        </div>
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.gallery.update', $galleryImage) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Champ pour le Titre --}}
                <div class="mb-3">
                    <label for="title" class="form-label">Titre de l'image</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $galleryImage->title) }}" required>
                </div>

                {{-- Champ pour le Fichier Image --}}
                <div class="mb-3">
                    <label for="image" class="form-label">Changer le fichier image</label>
                    <input type="file" name="image" id="image" class="form-control">
                    <small class="form-text text-muted">Laissez vide pour conserver l'image actuelle.</small>
                    @if($galleryImage->path)
                        <div class="mt-2">
                            <p>Image actuelle :</p>
                            <img src="{{ Storage::url($galleryImage->path) }}" alt="Aperçu" class="img-thumbnail" style="max-width: 200px;">
                        </div>
                    @endif
                </div>

                {{-- Champ pour le Texte Alternatif --}}
                <div class="mb-3">
                    <label for="alt_text" class="form-label">Texte alternatif (Optionnel)</label>
                    <input type="text" name="alt_text" id="alt_text" class="form-control" value="{{ old('alt_text', $galleryImage->alt_text) }}">
                </div>

                {{-- Champ pour l'Ordre d'Affichage --}}
                <div class="mb-3">
                    <label for="display_order" class="form-label">Ordre d'affichage</label>
                    <input type="number" name="display_order" id="display_order" class="form-control" value="{{ old('display_order', $galleryImage->display_order) }}" style="width: 120px;">
                </div>

                <button type="submit" class="btn btn-custom">Mettre à jour</button>
            </form>
        </div>
    </div>
</div>
@endsection
