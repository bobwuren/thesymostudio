<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

// Liaison des modèles et leurs policies
use App\Models\Post;
use App\Policies\PostPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Les mappings des policies pour l'application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
<<<<<<< HEAD
    Image::class => ImagePolicy::class,
=======
        Post::class => PostPolicy::class,
>>>>>>> secondaire/marco
    ];

    /**
     * Enregistre les services d'authentification / d'autorisation.
     */
    public function boot(): void
    {
        $this->registerPolicies(); // Important pour que Laravel charge les policies
    }
}
