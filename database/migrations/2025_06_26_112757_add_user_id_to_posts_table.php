<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute la migration : ajoute la colonne user_id à la table posts.
     */
    public function up(): void
    {
        // Vérifie si la colonne n'existe pas déjà pour éviter l'erreur "duplicate column"
        if (!Schema::hasColumn('posts', 'user_id')) {
            Schema::table('posts', function (Blueprint $table) {
                $table->foreignId('user_id')
                      ->nullable()
                      ->constrained()
                      ->onDelete('cascade');
            });
        }
    }

    /**
     * Annule la migration : supprime la colonne user_id de la table posts.
     */
    public function down(): void
    {
        // Vérifie si la colonne existe avant de tenter de la supprimer
        if (Schema::hasColumn('posts', 'user_id')) {
            Schema::table('posts', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            });
        }
    }
};
