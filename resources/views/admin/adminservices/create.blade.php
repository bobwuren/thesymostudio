{{-- resources/views/admin/services/create.blade.php --}}
@extends('admin.adminlayout.admin')

@section('title', 'Ajouter un Service')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Ajouter un nouveau service</h1>
        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="{{ route('admin.adminservices.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Titre du service</label>
                        <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="icon" class="form-label">Classe de l'icône</label>
                        <input type="text" name="icon" id="icon" class="form-control" value="{{ old('icon') }}" placeholder="Ex: fas fa-cogs">
                        <small class="form-text text-muted">Utilisez les classes de Font Awesome. Laissez vide si pas d'icône.</small>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-custom">Créer le service</button>
                </form>
            </div>
        </div>
    </div>
@endsection
