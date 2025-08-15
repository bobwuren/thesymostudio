@extends('admin.adminlayout.admin')

@section('title', 'Paramètres Généraux')

@section('content')
    <div class="page-header">
        <h1>Gestion des Paramètres</h1>
        <p class="lead">Modifiez ici les configurations générales du site.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.adminsetting.index') }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Section Identité du Site --}}
        <div class="card mb-4">
            <div class="card-header">
                <h4>Identité du Site</h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="site_name" class="form-label">Nom du Site <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('site_name') is-invalid @enderror" id="site_name" name="site_name"
                           value="{{ old('site_name', $settings['site_name'] ?? '') }}" required>
                    @error('site_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Affiché dans le titre de l'onglet et dans l'en-tête.</small>
                </div>
            </div>
        </div>

        {{-- Section Informations de Contact & Réseaux Sociaux --}}
        <div class="card mb-4">
            <div class="card-header">
                <h4>Informations de Contact & Réseaux Sociaux</h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="contact_email" class="form-label">Email de Contact Public <span class="text-danger">*</span></label>
                    <input type="email" class="form-control @error('contact_email') is-invalid @enderror" id="contact_email" name="contact_email"
                           value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" required>
                    @error('contact_email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">L'adresse où les visiteurs peuvent vous contacter.</small>
                </div>
                <div class="mb-3">
                    <label for="phone_number" class="form-label">Numéro de Téléphone <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('phone_number') is-invalid @enderror" id="phone_number" name="phone_number"
                           value="{{ old('phone_number', $settings['phone_number'] ?? '') }}" required>
                    @error('phone_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <hr>
                <div class="mb-3">
                    <label for="facebook_url" class="form-label">Lien page Facebook <span class="text-danger">*</span></label>
                    <input type="url" class="form-control @error('facebook_url') is-invalid @enderror" id="facebook_url" name="facebook_url"
                           value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}" placeholder="https://facebook.com/votrepseudo" required>
                    @error('facebook_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="instagram_url" class="form-label">Lien profil Instagram <span class="text-danger">*</span></label>
                    <input type="url" class="form-control @error('instagram_url') is-invalid @enderror" id="instagram_url" name="instagram_url"
                           value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}" placeholder="https://instagram.com/votrepseudo" required>
                    @error('instagram_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                 <div class="mb-3">
                    {{-- CORRECTION: le 'for' et 'id' doivent être uniques --}}
                    <label for="linkedin_url" class="form-label">Lien profil LinkedIn <span class="text-danger">*</span></label>
                    <input type="url" class="form-control @error('linkedin_url') is-invalid @enderror" id="linkedin_url" name="linkedin_url"
                           value="{{ old('linkedin_url', $settings['linkedin_url'] ?? '') }}" placeholder="https://linkedin.com/in/votrepseudo" required>
                    @error('linkedin_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                 <div class="mb-3">
                    {{-- CORRECTION: le 'for' et 'id' doivent être uniques --}}
                    <label for="twitter_url" class="form-label">Lien profil Twitter <span class="text-danger">*</span></label>
                    <input type="url" class="form-control @error('twitter_url') is-invalid @enderror" id="twitter_url" name="twitter_url"
                           value="{{ old('twitter_url', $settings['twitter_url'] ?? '') }}" placeholder="https://twitter.com/votrepseudo" required>
                    @error('twitter_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-custom btn-lg">Enregistrer tous les paramètres</button>
    </form>
@endsection
