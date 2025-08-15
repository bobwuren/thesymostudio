<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\Adminsetting;

class SettingsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
         if (Schema::hasTable('admin_settings')) {
            $settings = Adminsetting::first();
            // On partage la variable $settings avec TOUTES les vues
            View::share('siteSettings', $settings);
        }
    }
}
