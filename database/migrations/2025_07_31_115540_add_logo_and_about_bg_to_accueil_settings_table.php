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
        Schema::table('accueil_settings', function (Blueprint $table) {
                        $table->string('hero_logo')->nullable()->after('hero_background_image');
                        $table->string('about_background_image')->nullable()->after('about_description');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accueil_settings', function (Blueprint $table) {
            $table->dropColumn(['hero_logo', 'about_background_image']);
        });
    }
};
