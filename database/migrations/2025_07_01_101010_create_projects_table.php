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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('titre');                  // Titre du projet
            $table->text('description')->nullable(); // Description optionnelle
            $table->string('url')->nullable();        // URL du projet
            $table->string('image')->nullable();      // Chemin de l'image
            $table->boolean('published')->default(false); // Projet publié ou non
            $table->timestamp('published_at')->nullable(); // Date de publication
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
