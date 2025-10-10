<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportarCatalogoRequest; // el que ya creaste
use App\Services\OmdbService;
use App\Services\SakilaMapper;
use Illuminate\Support\Facades\DB;

class SakilaImportController extends Controller
{
    // POST /api/sakila/importar?titulo=...
    public function importar(ImportarCatalogoRequest $req, OmdbService $omdb)
    {
        $titulo = $req->input('titulo');

        $omdb = $omdb->buscarPorTitulo($titulo);
        // $omdb: ['imdb_id','titulo','anio','duracion_min','sinopsis','poster_url','rating_imdb','categorias'=>[], 'idiomas'=>[], 'actores'=>[], 'rated' => opcional]

        // Conexión: usa 'sakila' si la configuraste; si no, DB::connection() sin args.
        $conn = DB::connection('sakila');

        $filmId = $conn->transaction(function () use ($conn, $omdb) {

            // 1) LANGUAGE (primer idioma)
            $idioma = $omdb['idiomas'][0] ?? 'English';
            $idioma = mb_substr($idioma, 0, 20); // tabla language.name es corto
            $languageId = $conn->table('language')->where('name', $idioma)->value('language_id');
            if (!$languageId) {
                $languageId = $conn->table('language')->insertGetId([
                    'name' => $idioma,
                    'last_update' => now(),
                ]);
            }

            // 2) FILM (upsert por título + año; si prefieres usar imdb_id, podrías guardarlo en una columna libre o ignorarlo)
            $filmId = $conn->table('film')->where([
                ['title', '=', $omdb['titulo']],
                ['release_year', '=', $omdb['anio']]
            ])->value('film_id');

            $rating = SakilaMapper::mapRating($omdb['rated'] ?? null);

            $filmData = [
                'title'            => $omdb['titulo'],
                'description'      => $omdb['sinopsis'] ?? null,
                'release_year'     => $omdb['anio'] ?? null,
                'language_id'      => $languageId,
                'original_language_id' => null,
                'rental_duration'  => 3,
                'rental_rate'      => 4.99,
                'length'           => $omdb['duracion_min'] ?? null,
                'replacement_cost' => 19.99,
                'rating'           => $rating,
                'special_features' => null,
                'last_update'      => now(),
            ];

            if ($filmId) {
                $conn->table('film')->where('film_id', $filmId)->update($filmData);
            } else {
                $filmId = $conn->table('film')->insertGetId($filmData);
            }

            // (Opcional) film_text: algunas instalaciones lo usan para full-text
            if ($conn->getSchemaBuilder()->hasTable('film_text')) {
                // upsert simple
                $exists = $conn->table('film_text')->where('film_id', $filmId)->exists();
                $payload = [
                    'film_id' => $filmId,
                    'title' => $omdb['titulo'],
                    'description' => $omdb['sinopsis'] ?? null,
                ];
                if ($exists) {
                    $conn->table('film_text')->where('film_id', $filmId)->update($payload);
                } else {
                    $conn->table('film_text')->insert($payload);
                }
            }

            // 3) CATEGORIES
            $categorias = $omdb['categorias'] ?? [];
            foreach ($categorias as $catName) {
                $catName = trim($catName);
                if ($catName === '') continue;

                $categoryId = $conn->table('category')->where('name', $catName)->value('category_id');
                if (!$categoryId) {
                    $categoryId = $conn->table('category')->insertGetId([
                        'name' => $catName,
                        'last_update' => now(),
                    ]);
                }
                $exists = $conn->table('film_category')->where([
                    ['film_id', '=', $filmId],
                    ['category_id', '=', $categoryId],
                ])->exists();
                if (!$exists) {
                    $conn->table('film_category')->insert([
                        'film_id' => $filmId,
                        'category_id' => $categoryId,
                        'last_update' => now(),
                    ]);
                }
            }

            // 4) ACTORS
            $actores = $omdb['actores'] ?? [];
            foreach ($actores as $nombre) {
                $nombre = trim($nombre);
                if ($nombre === '') continue;

                $parts = preg_split('/\s+/', $nombre, 2);
                $first = mb_strtoupper($parts[0] ?? $nombre);
                $last  = mb_strtoupper($parts[1] ?? '-');

                $actorId = $conn->table('actor')->where([
                    ['first_name', '=', $first],
                    ['last_name', '=', $last],
                ])->value('actor_id');

                if (!$actorId) {
                    $actorId = $conn->table('actor')->insertGetId([
                        'first_name' => $first,
                        'last_name'  => $last,
                        'last_update'=> now(),
                    ]);
                }

                $exists = $conn->table('film_actor')->where([
                    ['film_id', '=', $filmId],
                    ['actor_id', '=', $actorId],
                ])->exists();
                if (!$exists) {
                    $conn->table('film_actor')->insert([
                        'actor_id' => $actorId,
                        'film_id' => $filmId,
                        'last_update' => now(),
                    ]);
                }
            }

            return $filmId;
        });

        return response()->json(['film_id' => $filmId], 201);
    }
}
