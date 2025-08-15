{{-- resources/views/admin/services/edit.blade.php --}}
@extends('admin.adminlayout.admin')

@section('title', 'Modifier le Service')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Modifier : {{ $service->title }}</h1>
        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="{{ route('admin.adminservices.update', $service) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="title" class="form-label">Titre du service</label>
                        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $service->title) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="icon" class="form-label">Classe de l'icône</label>
                        <input type="text" name="icon" id="icon" class="form-control" value="{{ old('icon', $service->icon) }}" placeholder="Ex: fas fa-cogs">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="5" required>{{ old('description', $service->description) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-custom">Mettre à jour</button>
                </form>
            </div>
        </div>
    </div>
@endsection
