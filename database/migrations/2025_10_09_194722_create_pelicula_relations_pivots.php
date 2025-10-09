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
        Schema::create('pelicula_categoria', function (Blueprint $t) {
            $t->foreignId('pelicula_id')->constrained()->cascadeOnDelete();
            $t->foreignId('categoria_id')->constrained()->cascadeOnDelete();
            $t->primary(['pelicula_id', 'categoria_id']);
        });
        Schema::create('pelicula_idioma', function (Blueprint $t) {
            $t->foreignId('pelicula_id')->constrained()->cascadeOnDelete();
            $t->foreignId('idioma_id')->constrained()->cascadeOnDelete();
            $t->primary(['pelicula_id', 'idioma_id']);
        });
        Schema::create('actor_pelicula', function (Blueprint $t) {
            $t->foreignId('actor_id')->constrained()->cascadeOnDelete();
            $t->foreignId('pelicula_id')->constrained()->cascadeOnDelete();
            $t->primary(['actor_id', 'pelicula_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actor_pelicula');
        Schema::dropIfExists('pelicula_idioma');
        Schema::dropIfExists('pelicula_categoria');
    }
};
