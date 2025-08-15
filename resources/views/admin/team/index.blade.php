@extends('admin.adminlayout.admin')
@section('title', 'Gestion de l\'Équipe')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Gestion de l'Équipe</h1>
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.team.create') }}" class="btn btn-custom">Ajouter un membre</a>
    </div>
    <div class="card shadow mb-4">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr><th>Photo</th><th>Nom</th><th>Poste</th><th>Actions</th></tr>
                </thead>
                {{-- DANS resources/views/admin/team/index.blade.php --}}

<tbody>
    @forelse ($teamMembers as $member)
        <tr>
            {{-- Colonne Photo --}}
            <td class="align-middle">
                <img src="{{ $member->photo ? Storage::url($member->photo) : 'https://via.placeholder.com/50' }}"
                     alt="{{ $member->name }}"
                     style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
            </td>

            {{-- Colonne Nom --}}
            <td class="align-middle">{{ $member->name }}</td>

            {{-- Colonne Poste --}}
            <td class="align-middle">{{ $member->position }}</td>

            {{-- =============================================== --}}
            {{-- === LA CORRECTION EST ICI, DANS LA COLONNE ACTIONS === --}}
            {{-- =============================================== --}}
            <td class="align-middle">
                {{-- Bouton "Modifier" qui est un VRAI lien --}}
                <a href="{{ route('admin.team.edit', $member) }}" class="btn btn-warning btn-sm">
                    Modifier
                </a>

                {{-- Bouton "Supprimer" qui est un VRAI formulaire --}}
                <form action="{{ route('admin.team.destroy', $member) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce membre ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                </form>
            </td>
            {{-- =============================================== --}}

        </tr>
    @empty
        <tr>
            <td colspan="4" class="text-center">Aucun membre d'équipe trouvé.</td>
        </tr>
    @endforelse
</tbody>
            </table>
        </div>
    </div>
</div>
@endsection
