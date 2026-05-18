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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');        // Título del libro
            $table->string('author');       // Autor
            $table->text('description');    // Sinopsis
            $table->string('cover_url')->nullable(); // Foto de portada
            $table->timestamps();           // created_at y updated_at (Obligatorios en Laravel)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
