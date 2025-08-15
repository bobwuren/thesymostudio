{{-- resources/views/admin/services/index.blade.php --}}
@extends('admin.adminlayout.admin')

@section('title', 'Gestion des Services')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Gestion des Services</h1>
        <p class="mb-4">Ajoutez, modifiez ou supprimez les services proposés sur votre site.</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.adminservices.create') }}" class="btn btn-custom">
                <i class="fas fa-plus"></i> Ajouter un service
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-custom">Liste des Services</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Icône</th>
                            <th>Titre</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $service)
                            <tr>
                                <td class="text-center"><i class="{{ $service->icon }} fa-2x text-custom"></i></td>
                                <td>{{ $service->title }}</td>
                                <td>
                                    <a href="{{ route('admin.adminservices.edit', $service) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.adminservices.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center">Aucun service trouvé.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
