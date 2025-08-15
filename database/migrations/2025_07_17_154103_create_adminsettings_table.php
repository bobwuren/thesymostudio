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
        Schema::create('admin_settings', function (Blueprint $table) {
        $table->id();
        $table->string('primary_color')->default('#4E73DF');
        $table->string('background_image')->nullable();
        $table->string('website_title')->default('Mon Site Vitrine');
        // Ajoutez d'autres champs pour le style ici (logo, police, etc.)
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adminsettings');
    }
};
