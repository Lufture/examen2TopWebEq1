<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class SakilaCatalogSeeder extends Seeder
{

    // crear inventario en store_id con esta cantidad para cada film (Lo podemos borrar después)
    private const ADD_INVENTORY   = true;
    private const INVENTORY_STORE = 1;
    private const INVENTORY_QTY   = 2;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Conexión a la BD Sakila (configúrala en config/database.php como 'sakila')
        $c = DB::connection('sakila');

        // Películas de ejemplo (puedes cambiar/añadir)
        $movies = [
            [
                'title'     => 'The Matrix',
                'year'      => 1999,
                'runtime'   => 136,
                'plot'      => 'A hacker learns about the true nature of reality.',
                'rating'    => 'R',
                'language'  => 'English',
                'genres'    => ['Action', 'Sci-Fi'],
                'actors'    => ['Keanu Reeves', 'Carrie-Anne Moss', 'Laurence Fishburne'],
            ],
            [
                'title'     => 'Spirited Away',
                'year'      => 2001,
                'runtime'   => 125,
                'plot'      => 'A girl enters a world ruled by gods, witches, and spirits.',
                'rating'    => 'PG',
                'language'  => 'Japanese',
                'genres'    => ['Animation', 'Adventure', 'Family'],
                'actors'    => ['Miyu Irino', 'Rumi Hiiragi'],
            ],
            [
                'title'     => 'Parasite',
                'year'      => 2019,
                'runtime'   => 132,
                'plot'      => 'Greed and class discrimination threaten a newly formed symbiotic relationship.',
                'rating'    => 'R',
                'language'  => 'Korean',
                'genres'    => ['Thriller', 'Drama'],
                'actors'    => ['Song Kang-ho', 'Choi Woo-shik'],
            ],
        ];

        foreach ($movies as $m) {
            $this->seedOne($c, $m);
        }
    }

    private function seedOne($c, array $m): void
    {
        $c->transaction(function () use ($c, $m) {
            // 1) LANGUAGE
            $langName  = mb_substr($m['language'] ?? 'English', 0, 20);
            $languageId = $c->table('language')->where('name', $langName)->value('language_id');
            if (!$languageId) {
                $languageId = $c->table('language')->insertGetId([
                    'name' => $langName,
                    'last_update' => now(),
                ]);
            }

            // 2) FILM (upsert por title + release_year)
            $filmId = $c->table('film')->where([
                ['title', '=', $m['title']],
                ['release_year', '=', (int) $m['year']],
            ])->value('film_id');

            $filmData = [
                'title'               => $m['title'],
                'description'         => $m['plot'] ?? null,
                'release_year'        => (int) $m['year'],
                'language_id'         => $languageId,
                'original_language_id'=> null,
                'rental_duration'     => 3,
                'rental_rate'         => 4.99,
                'length'              => isset($m['runtime']) ? (int) $m['runtime'] : null,
                'replacement_cost'    => 19.99,
                'rating'              => $this->mapRating($m['rating'] ?? null),
                'special_features'    => null,
                'last_update'         => now(),
            ];

            if ($filmId) {
                $c->table('film')->where('film_id', $filmId)->update($filmData);
            } else {
                $filmId = $c->table('film')->insertGetId($filmData);
            }

            // film_text (si existe en tu esquema)
            if ($c->getSchemaBuilder()->hasTable('film_text')) {
                $exists = $c->table('film_text')->where('film_id', $filmId)->exists();
                $payload = [
                    'film_id' => $filmId,
                    'title' => $m['title'],
                    'description' => $m['plot'] ?? null,
                ];
                if ($exists) {
                    $c->table('film_text')->where('film_id', $filmId)->update($payload);
                } else {
                    $c->table('film_text')->insert($payload);
                }
            }

            // 3) CATEGORIES (genres)
            foreach (($m['genres'] ?? []) as $name) {
                $name = trim($name);
                if ($name === '') continue;

                $categoryId = $c->table('category')->where('name', $name)->value('category_id');
                if (!$categoryId) {
                    $categoryId = $c->table('category')->insertGetId([
                        'name' => $name,
                        'last_update' => now(),
                    ]);
                }
                $exists = $c->table('film_category')->where([
                    ['film_id', '=', $filmId],
                    ['category_id', '=', $categoryId],
                ])->exists();
                if (!$exists) {
                    $c->table('film_category')->insert([
                        'film_id' => $filmId,
                        'category_id' => $categoryId,
                        'last_update' => now(),
                    ]);
                }
            }

            // 4) ACTORS
            foreach (($m['actors'] ?? []) as $full) {
                $full = trim($full);
                if ($full === '') continue;

                // Split en 2: first_name y last_name (si no hay, last_name = '-')
                $parts = preg_split('/\s+/', $full, 2);
                $first = mb_strtoupper($parts[0] ?? $full);
                $last  = mb_strtoupper($parts[1] ?? '-');

                $actorId = $c->table('actor')->where([
                    ['first_name', '=', $first],
                    ['last_name',  '=', $last],
                ])->value('actor_id');

                if (!$actorId) {
                    $actorId = $c->table('actor')->insertGetId([
                        'first_name' => $first,
                        'last_name'  => $last,
                        'last_update'=> now(),
                    ]);
                }

                $exists = $c->table('film_actor')->where([
                    ['film_id', '=', $filmId],
                    ['actor_id', '=', $actorId],
                ])->exists();
                if (!$exists) {
                    $c->table('film_actor')->insert([
                        'actor_id' => $actorId,
                        'film_id'  => $filmId,
                        'last_update' => now(),
                    ]);
                }
            }

            // 5) INVENTORY (opcional)
            if (self::ADD_INVENTORY) {
                $current = $c->table('inventory')
                    ->where('film_id', $filmId)
                    ->where('store_id', self::INVENTORY_STORE)
                    ->count();

                $toCreate = max(0, self::INVENTORY_QTY - $current);
                for ($i = 0; $i < $toCreate; $i++) {
                    $c->table('inventory')->insert([
                        'film_id' => $filmId,
                        'store_id' => self::INVENTORY_STORE,
                        'last_update' => now(),
                    ]);
                }
            }
        });
    }

    private function mapRating(?string $rated): string
    {
        $valid = ['G','PG','PG-13','R','NC-17'];
        if (!$rated) return 'PG-13';
        $r = strtoupper(trim($rated));
        $r = str_replace(['PG13','PG_13','PG- 13'], 'PG-13', $r);
        return in_array($r, $valid, true) ? $r : 'PG-13';
    }
}
