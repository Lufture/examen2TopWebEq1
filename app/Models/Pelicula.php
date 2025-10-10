<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pelicula extends Model
{
    use HasFactory;

    protected $fillable = [
        'imdb_id','titulo','anio','duracion_min','sinopsis','precio_renta',
        'rating_imdb','poster_url'
    ];

    public function categorias() { return $this->belongsToMany(Categoria::class); }
    public function idiomas()    { return $this->belongsToMany(Idioma::class); }
    public function actores()    { return $this->belongsToMany(Actor::class); }

    /**
     * Crea/actualiza una película a partir de datos OMDb (array normalizado)
     * y sincroniza categorías/idiomas/actores.
     */
    public static function upsertFromOmdb(array $d): array
    {
        $pelicula = static::updateOrCreate(
            ['imdb_id' => $d['imdb_id'] ?? null],
            [
                'titulo'       => $d['titulo'] ?? '',
                'anio'         => $d['anio'] ?? null,
                'duracion_min' => $d['duracion_min'] ?? null,
                'sinopsis'     => $d['sinopsis'] ?? null,
                'poster_url'   => $d['poster_url'] ?? null,
                'rating_imdb'  => $d['rating_imdb'] ?? null,
            ]
        );

        // categorías
        if (!empty($d['categorias'])) {
            $ids = collect($d['categorias'])->map(function ($nombre) {
                return Categoria::firstOrCreate(['nombre' => trim($nombre)])->id;
            });
            $pelicula->categorias()->syncWithoutDetaching($ids);
        }

        // idiomas
        if (!empty($d['idiomas'])) {
            $ids = collect($d['idiomas'])->map(function ($nombre) {
                return Idioma::firstOrCreate(['nombre' => trim($nombre)])->id;
            });
            $pelicula->idiomas()->syncWithoutDetaching($ids);
        }

        // actores
        if (!empty($d['actores'])) {
            $ids = collect($d['actores'])->map(function ($nombre) {
                return Actor::firstOrCreate(['nombre' => trim($nombre)])->id;
            });
            $pelicula->actores()->syncWithoutDetaching($ids);
        }

        return [$pelicula, true];
    }
}
