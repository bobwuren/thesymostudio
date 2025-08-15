@extends('admin.adminlayout.admin')

@section('title', 'Gestion des Réalisations')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Gestion des Réalisations</h1>
        <p class="mb-4">Ajoutez, modifiez ou supprimez les réalisations de votre portfolio.</p>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.realisations.create') }}" class="btn btn-custom">
                <i class="fas fa-plus"></i> Ajouter une réalisation
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Liste des Réalisations</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Titre</th>

                                <th>Catégorie</th>

                                <th style="width: 150px;">Actions</th>
                                <th>URL</th>
                            </tr>
                        </thead>

                        {{-- DANS resources/views/admin/realisations/index.blade.php --}}

<tbody>
    @forelse ($realisations as $realisation)  {{-- Ou ($projects as $project) --}}
        <tr>
            {{-- Cellule pour l'Image --}}
            <td class="align-middle">
                @if($realisation->image)
                    <img src="{{ Storage::url($realisation->image) }}" alt="Image pour {{ $realisation->title }}" style="width: 100px; height: auto; border-radius: 5px;">
                @else
                    <span class="text-muted">Pas d'image</span>
                @endif
            </td>

            {{-- Cellule pour le Titre --}}
            <td class="align-middle">
                {{ $realisation->title }}
            </td>

            {{-- Cellule pour la Catégorie --}}
            <td class="align-middle">
                {{ $realisation->category ?? 'N/A' }} {{-- ?? 'N/A' affiche N/A si la catégorie est vide --}}
            </td>

            {{-- Cellule pour les Actions --}}
            <td class="align-middle">
                <a href="{{ route('admin.realisations.edit', $realisation) }}" class="btn btn-warning btn-sm" title="Modifier">
                    <i class="fas fa-edit"></i>
                </a>

                <form action="{{ route('admin.realisations.destroy', $realisation) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette réalisation ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-custom btn-sm" title="Supprimer">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
    @empty
        {{-- Ce bloc s'affiche s'il n'y a aucune réalisation --}}
        <tr>
            <td colspan="4" class="text-center py-4">Aucune réalisation n'a été trouvée. <a href="{{ route('admin.realisations.create') }}">Commencez par en ajouter une.</a></td>
        </tr>
    @endforelse
</tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
