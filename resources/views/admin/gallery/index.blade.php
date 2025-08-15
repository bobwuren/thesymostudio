@extends('admin.adminlayout.admin')

@section('title', 'Gestion de la Galerie')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion de la Galerie</h1>
        <a href="{{ route('admin.gallery.create') }}" class="btn btn-danger">Ajouter une image</a>
    </div>

    <table class="table table-bordered table-striped text-center">
        <thead class="thead-dark">
            <tr>
                <th>Image</th>
                <th>Titre</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($images as $image)
                <tr>
                    <td>
                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="Image" width="100" height="80">
                    </td>
                    <td>{{ $image->title }}</td>
                    <td>
                        <a href="{{ route('admin.gallery.edit', $image->id) }}" class="btn btn-warning btn-sm">Modifier</a>

                        <form action="{{ route('admin.gallery.destroy', $image->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette image ?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach

            @if($images->isEmpty())
                <tr>
                    <td colspan="3">Aucune image disponible pour le moment.</td>
                </tr>
            @endif
        </tbody>
    </table>
@endsection
