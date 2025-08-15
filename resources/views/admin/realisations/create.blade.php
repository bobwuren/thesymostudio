@extends('admin.adminlayout.admin')

@section('title', 'Ajouter une Réalisation')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Ajouter une nouvelle réalisation</h1>

        <div class="card shadow mb-4">
            <div class="card-body">
                <input type="file" name="image" id="image" class="form-control" required>

                {{-- Formulaire pour la création --}}
                <form action="{{ route('admin.realisations.store') }}" method="POST" enctype="multipart/form-data">
                    {{-- On inclut le formulaire partiel --}}
                    @include('admin.realisations.form')
                </form>
            </div>
        </div>
    </div>
@endsection
