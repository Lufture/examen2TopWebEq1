<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportarCatalogoRequest; // si no lo usas, puedes cambiar por Request+validate()
use App\Services\OmdbService;
use App\Services\SakilaMapper;
use Illuminate\Support\Facades\DB;

class SakilaImportController extends Controller
{
    // POST /api/sakila/importar  (JSON: { "titulo": "The Matrix" } o query ?titulo=...)
    public function importar(ImportarCatalogoRequest $req, OmdbService $omdbService)
    {
        $titulo = $req->input('titulo');

        // Llamar a OMDb
        try {
            // $om: ['imdb_id','titulo','anio','duracion_min','sinopsis','poster_url','rating_imdb','categorias'=>[], 'idiomas'=>[], 'actores'=>[], 'rated'=>opcional]
            $om = $omdbService->buscarPorTitulo($titulo);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Error consultando OMDb',
                'error'   => $e->getMessage(),
            ], 502);
        }

        // Decidir conexión: usa 'mysql' si está configurada, si no usa la default
        $connectionName = config('database.connections.mysql') ? 'examen2topwebeq1' : config('database.default');
        $conn = DB::connection($connectionName);

        // Transacción en Sakila
        $filmId = $conn->transaction(function () use ($conn, $om) {

            // --- LANGUAGE (primer idioma) ---
            $idioma = $om['idiomas'][0] ?? 'English';
            $idioma = mb_substr($idioma, 0, 20); // language.name es corto (Sakila)
            $languageId = $conn->table('language')->where('name', $idioma)->value('language_id');
            if (!$languageId) {
                $languageId = $conn->table('language')->insertGetId([
                    'name'        => $idioma,
                    'last_update' => now(),
                ]);
            }

            // --- FILM (upsert por título + año) ---
            $title = $om['titulo'];
            $year  = isset($om['anio']) ? (int) $om['anio'] : null;
            $len   = isset($om['duracion_min']) ? (int) $om['duracion_min'] : null;

            $filmId = $conn->table('film')->where([
                ['title', '=', $title],
                ['release_year', '=', $year],
            ])->value('film_id');

            $rating = SakilaMapper::mapRating($om['rated'] ?? null);

            $filmData = [
                'title'                 => $title,
                'description'           => $om['sinopsis'] ?? null,
                'release_year'          => $year,
                'language_id'           => $languageId,
                'original_language_id'  => null,
                'rental_duration'       => 3,
                'rental_rate'           => 4.99,
                'length'                => $len,
                'replacement_cost'      => 19.99,
                'rating'                => $rating,
                'special_features'      => null,
                'last_update'           => now(),
            ];

            if ($filmId) {
                $conn->table('film')->where('film_id', $filmId)->update($filmData);
            } else {
                $filmId = $conn->table('film')->insertGetId($filmData);
            }

            // --- film_text (si existe en tu esquema) ---
            if ($conn->getSchemaBuilder()->hasTable('film_text')) {
                $payload = [
                    'film_id'     => $filmId,
                    'title'       => $title,
                    'description' => $om['sinopsis'] ?? null,
                ];
                $exists = $conn->table('film_text')->where('film_id', $filmId)->exists();
                $exists
                    ? $conn->table('film_text')->where('film_id', $filmId)->update($payload)
                    : $conn->table('film_text')->insert($payload);
            }

            // --- CATEGORIES ---
            foreach (($om['categorias'] ?? []) as $catName) {
                $catName = trim($catName);
                if ($catName === '') continue;

                $categoryId = $conn->table('category')->where('name', $catName)->value('category_id');
                if (!$categoryId) {
                    $categoryId = $conn->table('category')->insertGetId([
                        'name'        => $catName,
                        'last_update' => now(),
                    ]);
                }
                $exists = $conn->table('film_category')->where([
                    ['film_id',    '=', $filmId],
                    ['category_id','=', $categoryId],
                ])->exists();
                if (!$exists) {
                    $conn->table('film_category')->insert([
                        'film_id'     => $filmId,
                        'category_id' => $categoryId,
                        'last_update' => now(),
                    ]);
                }
            }

            // --- ACTORS ---
            foreach (($om['actores'] ?? []) as $nombre) {
                $nombre = trim($nombre);
                if ($nombre === '') continue;

                $parts = preg_split('/\s+/', $nombre, 2);
                $first = mb_strtoupper($parts[0] ?? $nombre);
                $last  = mb_strtoupper($parts[1] ?? '-');

                $actorId = $conn->table('actor')->where([
                    ['first_name', '=', $first],
                    ['last_name',  '=', $last],
                ])->value('actor_id');

                if (!$actorId) {
                    $actorId = $conn->table('actor')->insertGetId([
                        'first_name'  => $first,
                        'last_name'   => $last,
                        'last_update' => now(),
                    ]);
                }

                $exists = $conn->table('film_actor')->where([
                    ['film_id', '=', $filmId],
                    ['actor_id','=', $actorId],
                ])->exists();

                if (!$exists) {
                    $conn->table('film_actor')->insert([
                        'actor_id'    => $actorId,
                        'film_id'     => $filmId,
                        'last_update' => now(),
                    ]);
                }
            }

            return $filmId;
        });

        return response()->json(['film_id' => $filmId], 201);
    }
}
