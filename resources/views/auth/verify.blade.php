@extends('layouts.app')

@section('content')
<div class="container vh-100 d-flex align-items-center justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header text-center bg-primary text-white fs-4 fw-bold">
                {{ __('Vérification de l\'adresse email') }}
            </div>

            <div class="card-body p-4">
                @if (session('resent'))
                    <div class="alert alert-success" role="alert">
                        {{ __('Un nouveau lien de vérification a été envoyé à votre adresse email.') }}
                    </div>
                @endif

                <p>
                    {{ __('Avant de continuer, veuillez vérifier votre adresse email en cliquant sur le lien que nous vous avons envoyé.') }}
                </p>

                <p>
                    {{ __('Si vous n\'avez pas reçu l\'email') }},
                    <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 m-0 align-baseline">{{ __('cliquez ici pour en demander un autre') }}</button>.
                    </form>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
