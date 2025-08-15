@extends('layouts.app')

@section('title', 'Galerie Photos')

@section('breadcrumbs')
    <li class="breadcrumb-item active">Galerie</li>
@endsection

@section('content')
<div class="container py-4">
    <!-- En-tête -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h1 class="display-4 fw-bold text-gradient">Galerie <span class="text-primary">Photos</span></h1>
            <p class="lead text-muted mb-0">Explorez notre collection visuelle</p>
            @if(!empty($images) && count($images) > 0)
                <small class="text-muted">
                    {{ count($images) }} photo(s) sur cette page
                    @if(is_object($images) && method_exists($images, 'currentPage'))
                        - Page {{ $images->currentPage() }}/{{ $images->lastPage() }}
                    @endif
                </small>
            @endif
        </div>
        @auth
        <button class="btn btn-primary px-4 shadow-sm" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#uploadForm"
                aria-expanded="false"
                aria-controls="uploadForm">
            <i class="fas fa-plus me-2"></i>Ajouter une photo
        </button>
        @endauth
    </div>

    <!-- Formulaire d'upload -->
    @auth
    <div class="collapse mb-4" id="uploadForm">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="fas fa-upload me-2"></i>Partager une image</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data" id="imageUploadForm">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="title" class="form-label fw-medium">Titre *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                   id="title" name="title" required maxlength="100" value="{{ old('title') }}"
                                   placeholder="Donnez un titre à votre image">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="image" class="form-label fw-medium">Image *</label>
                            <div class="file-upload-wrapper">
                                <input type="file" class="form-control @error('image') is-invalid @enderror"
                                       id="image" name="image" required accept="image/jpeg,image/png,image/webp"
                                       onchange="previewImage(this)">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mt-3 d-none" id="imagePreviewContainer">
                                <div class="position-relative d-inline-block">
                                    <img id="imagePreview" src="#" alt="Aperçu" class="img-thumbnail rounded" style="max-height: 180px;">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 rounded-circle"
                                            onclick="clearImagePreview()" style="width: 30px; height: 30px;">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <small class="text-muted d-block mt-1">Formats acceptés: JPG, PNG, WEBP (max 2MB)</small>
                        </div>
                        <div class="col-12 d-flex justify-content-end gap-3 pt-2">
                            <button type="button" class="btn btn-outline-secondary px-4"
                                    data-bs-toggle="collapse" data-bs-target="#uploadForm">
                                Annuler
                            </button>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm" id="submitBtn">
                                <i class="fas fa-upload me-1"></i> Publier
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endauth

    <!-- Messages d'alerte -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-circle me-2"></i>
                <div>{{ session('error') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    <!-- Galerie d'images -->
    @if(!empty($images) && count($images) > 0)
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach ($images as $image)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <div class="position-relative" style="height: 200px; overflow: hidden;">
                            <img src="{{ asset('storage/public/' . $image->path) }}"
                                 class="card-img-top h-100 w-100 object-fit-cover"
                                 alt="{{ $image->title }}">
                            <div class="position-absolute top-0 end-0 p-2">
                                <span class="badge bg-dark bg-opacity-50 text-white">
                                    {{ $image->created_at->format('d/m/Y') }}
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title text-truncate">{{ $image->title }}</h5>
                            <p class="card-text text-muted small mb-1">
                                <i class="fas fa-user me-1"></i> {{ $image->user->name }}
                            </p>
                        </div>
                        @auth
                        <div class="card-footer bg-transparent border-top-0 pt-0">
                            <div class="d-flex justify-content-end">
                                @if(auth()->id() === $image->user_id)
                                <form action="{{ route('images.destroy', $image->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette image ?')">
                                        <i class="fas fa-trash-alt me-1"></i> Supprimer
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if(is_object($images) && method_exists($images, 'links'))
            <div class="d-flex justify-content-center mt-5">
                {{ $images->links() }}
            </div>
        @endif
    @else
        <div class="text-center py-5 my-4 bg-light rounded-3">
            <i class="fas fa-images fa-4x text-muted mb-4 opacity-50"></i>
            <h4 class="text-muted mb-3">La galerie est vide</h4>
            <p class="text-muted mb-4">Partagez vos premières images avec la communauté</p>
            @auth
            <button class="btn btn-primary px-4 shadow-sm" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#uploadForm"
                    aria-expanded="false"
                    aria-controls="uploadForm">
                <i class="fas fa-plus me-2"></i>Ajouter une photo
            </button>
            @endauth
        </div>
    @endif
</div>
@endsection

@section('styles')
<style>
    .text-gradient {
        background: linear-gradient(to right, #0d6efd, #20c997);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        display: inline-block;
    }
    .file-upload-wrapper {
        position: relative;
        margin-bottom: 1rem;
    }
    .file-upload-wrapper:after {
        content: "Parcourir";
        position: absolute;
        top: 0;
        right: 0;
        display: block;
        padding: 0.375rem 0.75rem;
        background: #e9ecef;
        color: #495057;
        border-left: 1px solid #ced4da;
        border-radius: 0 0.375rem 0.375rem 0;
        pointer-events: none;
    }
    .file-upload-wrapper input {
        padding-right: 85px;
        cursor: pointer;
    }
    .object-fit-cover {
        object-fit: cover;
    }
</style>
@endsection

@section('scripts')
<script>
    function previewImage(input) {
        const previewContainer = document.getElementById('imagePreviewContainer');
        const preview = document.getElementById('imagePreview');
        const file = input.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.classList.remove('d-none');
            }

            reader.readAsDataURL(file);
        }
    }

    function clearImagePreview() {
        const previewContainer = document.getElementById('imagePreviewContainer');
        const preview = document.getElementById('imagePreview');
        const fileInput = document.getElementById('image');

        fileInput.value = '';
        preview.src = '#';
        previewContainer.classList.add('d-none');
    }
</script>
@endsection
