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
        Schema::create('realisations', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Titre de la réalisation
        $table->text('description'); // Description
        $table->string('image')->nullable(); // Chemin de l'image de la réalisation
        $table->string('category')->nullable(); // Catégorie (ex: "Développement Web", "Design Graphique")
        $table->string('url')->nullable(); // <- Ajoute cette ligne

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('realisations');
    }
};
