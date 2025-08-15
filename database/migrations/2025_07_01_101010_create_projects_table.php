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
<<<<<<< HEAD
        // database/migrations/xxxx_xx_xx_xxxxxx_create_projects_table.php
        Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description');
        $table->string('image')->nullable();
        $table->string('url')->nullable();
        $table->boolean('published')->default(true);
        $table->timestamps();
    });
=======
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
>>>>>>> secondaire/marco
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
