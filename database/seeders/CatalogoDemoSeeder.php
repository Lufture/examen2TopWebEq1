<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pelicula;
use App\Models\Categoria;
use App\Models\Idioma;
use App\Models\Actor;

class CatalogoDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pelicula = Pelicula::firstOrCreate(
            ['titulo' => 'Película Demo'],
            ['anio' => 2020, 'precio_renta' => 35.00, 'sinopsis' => 'Demo']
        );
        $cat = Categoria::firstOrCreate(['nombre' => 'Drama']);
        $idi = Idioma::firstOrCreate(['nombre' => 'Spanish']);
        $act = Actor::firstOrCreate(['nombre' => 'Actriz Demo']);

        $pelicula->categorias()->syncWithoutDetaching([$cat->id]);
        $pelicula->idiomas()->syncWithoutDetaching([$idi->id]);
        $pelicula->actores()->syncWithoutDetaching([$act->id]);
    }
}
