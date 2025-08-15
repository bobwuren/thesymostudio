<<<<<<< HEAD
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
=======
@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 fw-bold">Ajouter un nouveau projet</h2>

    {{-- Message de succès --}}
    @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data" novalidate>
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label fw-semibold">Nom du projet <span class="text-danger">*</span></label>
            <input
                type="text"
                class="form-control @error('title') is-invalid @enderror"
                id="title"
                name="title"
                value="{{ old('title') }}"
                required
                placeholder="Nom du site web créé"
                aria-describedby="titleHelp"
            >
            <div id="titleHelp" class="form-text">Le nom affiché pour ce projet.</div>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="url" class="form-label fw-semibold">URL du site <span class="text-danger">*</span></label>
            <input
                type="url"
                class="form-control @error('url') is-invalid @enderror"
                id="url"
                name="url"
                value="{{ old('url') }}"
                required
                placeholder="https://exemple.com"
                aria-describedby="urlHelp"
            >
            <div id="urlHelp" class="form-text">Adresse complète du site (avec https://).</div>
            @error('url')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
            <textarea
                class="form-control @error('description') is-invalid @enderror"
                id="description"
                name="description"
                rows="6"
                required
                placeholder="Décrivez brièvement le projet"
                aria-describedby="descHelp"
            >{{ old('description') }}</textarea>
            <div id="descHelp" class="form-text">Une présentation concise du projet.</div>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="image" class="form-label fw-semibold">Capture d'écran (optionnelle)</label>
            <input
                type="file"
                class="form-control @error('image') is-invalid @enderror"
                id="image"
                name="image"
                accept="image/png, image/jpeg, image/gif, image/webp"
                aria-describedby="imageHelp"
            >
            <div id="imageHelp" class="form-text">Formats acceptés : PNG, JPG, GIF, WEBP.</div>
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-start gap-2">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-2"></i>Enregistrer
            </button>
            <button type="reset" class="btn btn-outline-secondary px-4">
                <i class="bi bi-arrow-counterclockwise me-2"></i>Réinitialiser
            </button>
        </div>
    </form>
</div>
@endsection
>>>>>>> secondaire/marco
