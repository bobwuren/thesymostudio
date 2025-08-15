@extends('layouts.app')

@section('content')

<section class="bg-light py-5 text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Nous <span class="text-primary">Contacter</span></h1>
        <p class="lead text-muted">Une question, un projet ? Notre équipe est à votre écoute.</p>
    </div>
</section>


<section id="contact" class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-envelope-fill text-primary display-4 mb-3"></i>
                                <h5>Email</h5>
                                <a href="mailto:contact@ourcms.com" class="text-decoration-none">laboumarcleon@gmail.com</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-telephone-fill text-primary display-4 mb-3"></i>
                                <h5>Téléphone</h5>
                                <a href="tel:+22891273639" class="text-decoration-none">+228 91 27 36 39</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-geo-alt-fill text-primary display-4 mb-3"></i>
                                <h5>Adresse</h5>
                                <p class="mb-0">Lomé, TOGO</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h2 class="text-center mb-4">Envoyez-nous un message</h2>

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('contact.send') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nom <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control" required value="{{ old('name') }}" placeholder="Votre nom">
                                    @error('name')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control" required value="{{ old('email') }}" placeholder="exemple@mail.com">
                                    @error('email')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="subject" class="form-label">Sujet <span class="text-danger">*</span></label>
                                    <input type="text" name="subject" id="subject" class="form-control" required value="{{ old('subject') }}" placeholder="Objet de votre message">
                                    @error('subject')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                    <textarea name="message" id="message" class="form-control" rows="5" required placeholder="Votre message...">{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="newsletter" id="newsletter" checked>
                                        <label class="form-check-label" for="newsletter">
                                            S'inscrire à notre newsletter
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 py-2">
                                        <i class="bi bi-send-fill me-2"></i>Envoyer le message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    #contact .card {
        transition: transform 0.3s ease;
    }

    #contact .card:hover {
        transform: translateY(-5px);
    }

    iframe {
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .form-control, .form-select {
        border-radius: 8px;
        padding: 10px 15px;
    }

    .btn-primary {
        border-radius: 8px;
    }
</style>
@endsection
