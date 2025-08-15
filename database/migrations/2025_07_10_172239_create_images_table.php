<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // database/migrations/xxxx_xx_xx_create_images_table.php
        Schema::create('images', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('path'); // Chemin de stockage de l'image
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->timestamps();
});
    }

    public function down()
    {
        Schema::dropIfExists('images');
    }
};
