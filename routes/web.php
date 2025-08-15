<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\RealisationController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Auth;

// Auth routes (login, register, etc.)
Auth::routes();

// Routes publiques
Route::get('/', [PostController::class, 'index'])->name('home'); // Page d'accueil avec les posts
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/realisations', [RealisationController::class, 'index'])->name('realisations');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// Routes protégées par auth
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    // CRUD admin pour les posts (sans index ni show)
    Route::resource('posts', PostController::class)->except(['index', 'show']);

    // CRUD admin pour les projets
    Route::resource('projects', ProjectController::class)->except(['index', 'show']);
});

// CRUD admin pour les services (index et show sont publics)
Route::resource('services', ServiceController::class)->except(['index', 'show']);

// CRUD admin pour les réalisations (index et show sont publics)
Route::resource('realisations', RealisationController::class)->except(['index', 'show']);
