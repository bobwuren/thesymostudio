@extends('admin.adminlayout.admin')
@section('title', 'Ajouter un Membre')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Ajouter un nouveau membre</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.team.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                {{-- Tous les champs doivent être inclus ici --}}
                @include('admin.team.form')

                {{-- Bouton de soumission --}}
                <button type="submit" class="btn btn-primary mt-3">Créer</button>
            </form>
        </div>
    </div>
</div>
@endsection
