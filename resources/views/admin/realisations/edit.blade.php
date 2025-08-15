@extends('admin.adminlayout.admin')

@section('title', 'Modifier la Réalisation')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Modifier : {{ $realisation->title }}</h1>

        <div class="card shadow mb-4">
            <div class="card-body">
                {{-- Formulaire pour la modification --}}
                <form action="{{ route('admin.realisations.update', $realisation) }}" method="POST" enctype="multipart/form-data">
                    {{-- On doit spécifier la méthode PUT pour la mise à jour --}}
                    @method('PUT')

                    {{-- On inclut le même formulaire partiel, qui sera pré-rempli --}}
                    @include('admin.realisations.form')
                </form>
            </div>
        </div>
    </div>
@endsection
