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
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
                $table->string('title'); // Ex: "Page d'Accueil"
        $table->string('slug')->unique(); // Ex: "accueil", utilisé dans l'URL
        $table->json('content')->nullable(); // LA CLÉ ! Tout le contenu sera ici.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
