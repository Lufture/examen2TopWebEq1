<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Http;
use App\Models\Pelicula;

class CatalogoImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_importa_desde_omdb_y_guarda_relaciones(): void
    {
        Http::fake([
            'omdbapi.com/*' => Http::response([
                'Response' => 'True',
                'imdbID'   => 'tt0133093',
                'Title'    => 'The Matrix',
                'Year'     => '1999',
                'Runtime'  => '136 min',
                'Plot'     => 'A hacker learns about the true nature of reality.',
                'Poster'   => 'https://poster/matrix.jpg',
                'imdbRating' => '8.7',
                'Genre'    => 'Action, Sci-Fi',
                'Language' => 'English',
                'Actors'   => 'Keanu Reeves, Carrie-Anne Moss',
            ], 200),
        ]);

        $res = $this->postJson('/api/catalogo/importar', ['titulo' => 'The Matrix']);
        $res->assertCreated()->assertJsonFragment(['imdb_id' => 'tt0133093']);

        $this->assertDatabaseHas('peliculas', ['titulo' => 'The Matrix']);
        $this->assertDatabaseHas('categorias', ['nombre' => 'Action']);
        $this->assertDatabaseHas('idiomas', ['nombre' => 'English']);
        $this->assertDatabaseHas('actores', ['nombre' => 'Keanu Reeves']);
    }
}
