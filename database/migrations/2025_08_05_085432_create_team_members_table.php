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
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_id')->nullable()->after('name');
        $table->foreign('role_id')->references('id')->on('roles')->onDelete('set null');
        $table->dropColumn('position'); 
                    $table->string('name');
        $table->string('position'); // Ex: "Développeur Principal", "Designer UI/UX"
        $table->string('photo')->nullable();
        $table->string('linkedin_url')->nullable();
        $table->string('twitter_url')->nullable();
        $table->integer('display_order')->default(0); // Pour contrôler l'ordre d'affichage

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
