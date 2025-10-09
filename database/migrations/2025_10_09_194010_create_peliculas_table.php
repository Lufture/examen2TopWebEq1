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
        Schema::create('peliculas', function (Blueprint $t) {
            $t->id();
            $t->string('imdb_id')->nullable()->unique();       // ej. tt0133093
            $t->string('titulo');
            $t->unsignedSmallInteger('anio')->nullable();
            $t->unsignedSmallInteger('duracion_min')->nullable();
            $t->text('sinopsis')->nullable();
            $t->decimal('precio_renta', 8, 2)->default(40.00); // ajustable
            $t->decimal('rating_imdb', 3, 1)->nullable();      // ej 8.7
            $t->string('poster_url')->nullable();
            $t->timestamps();

            $t->index(['titulo']);
            $t->index(['anio']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peliculas');
    }
};
