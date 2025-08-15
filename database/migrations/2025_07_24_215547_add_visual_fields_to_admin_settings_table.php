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
        Schema::table('admin_settings', function (Blueprint $table) {
                $table->string('background_color')->default('#f8f9fc')->after('primary_color');
        $table->string('text_color')->default('#5a5c69')->after('background_color');
        $table->string('logo')->nullable()->after('text_color');
        $table->string('favicon')->nullable()->after('logo');
        $table->string('hero_title')->nullable()->after('favicon');
        $table->text('hero_subtitle')->nullable()->after('hero_title');
        $table->string('hero_background')->nullable()->after('hero_subtitle');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin_settings', function (Blueprint $table) {
            //
        });
    }
};
