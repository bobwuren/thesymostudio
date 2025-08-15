@extends('admin.adminlayout.admin')
@section('title', 'Modifier un Membre')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Modifier : {{ $teamMember->name }}</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.team.update', $teamMember) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.team.form')
            </form>
        </div>
    </div>
</div>
@endsection
