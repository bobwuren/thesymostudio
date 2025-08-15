<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('accueil_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_title')->default('Titre par défaut');
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_background_image')->nullable();
            $table->string('about_title')->default('À Propos de Nous');
            $table->text('about_description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accueil_settings');
    }
};
