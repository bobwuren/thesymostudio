@extends('layouts.app')

@section('content')
<div class="container vh-100 d-flex align-items-center justify-content-center">
    <div class="col-12 col-md-8 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header text-center bg-primary text-white fs-4 fw-bold">
                {{ __('Connexion') }}
            </div>

            <div class="card-body p-4">
                <form method="POST" action="{{ route('login') }}" novalidate>
                    @csrf

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('Adresse Email') }}</label>
                        <input
                            id="email"
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            autofocus
                            aria-describedby="emailHelp"
                            placeholder="exemple@mail.com"
                        >
                        <div id="emailHelp" class="form-text">Entrez votre adresse email.</div>
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label for="password" class="form-label">{{ __('Mot de passe') }}</label>
                        <input
                            id="password"
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            aria-describedby="passwordHelp"
                        >
                        <div id="passwordHelp" class="form-text">Votre mot de passe.</div>
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Remember me --}}
                    <div class="mb-3 form-check">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="remember"
                            name="remember"
                            {{ old('remember') ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="remember">{{ __('Se souvenir de moi') }}</label>
                    </div>

                    {{-- Submit + forgot password --}}
                    <div class="d-flex justify-content-between align-items-center">
                        <button
                            type="submit"
                            class="btn btn-primary px-4"
                            style="transition: background-color 0.3s ease;"
                            onmouseover="this.style.backgroundColor='#0b5ed7'"
                            onmouseout="this.style.backgroundColor=''"
                        >
                            {{ __('Se connecter') }}
                        </button>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-decoration-none">
                                {{ __('Mot de passe oublié ?') }}
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
