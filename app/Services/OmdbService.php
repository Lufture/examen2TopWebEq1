<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OmdbService
{
    protected string $endpoint = 'http://www.omdbapi.com/';

    public function buscarPorTitulo(string $titulo): array
    {
        $apikey = config('services.omdb.key') ?? env('OMDB_API_KEY');
        throw_if(empty($apikey), \RuntimeException::class, 'Falta OMDB_API_KEY');

        $res = Http::timeout(10)->get($this->endpoint, [
            'apikey' => $apikey,
            't'      => $titulo,
            'type'   => 'movie',
            'plot'   => 'short',
        ])->throw()->json();

        if (($res['Response'] ?? 'False') !== 'True') {
            throw new \RuntimeException($res['Error'] ?? 'No encontrado en OMDb');
        }

        return [
            'imdb_id'      => $res['imdbID'] ?? null,
            'titulo'       => $res['Title'] ?? null,
            'anio'         => isset($res['Year']) ? (int)substr($res['Year'], 0, 4) : null,
            'duracion_min' => isset($res['Runtime']) ? (int) filter_var($res['Runtime'], FILTER_SANITIZE_NUMBER_INT) : null,
            'sinopsis'     => $res['Plot'] ?? null,
            'poster_url'   => ($res['Poster'] ?? null) !== 'N/A' ? $res['Poster'] : null,
            'rating_imdb'  => isset($res['imdbRating']) && $res['imdbRating'] !== 'N/A' ? (float)$res['imdbRating'] : null,
            'categorias'   => !empty($res['Genre'])    ? array_map('trim', explode(',', $res['Genre']))    : [],
            'idiomas'      => !empty($res['Language']) ? array_map('trim', explode(',', $res['Language'])) : [],
            'actores'      => !empty($res['Actors'])   ? array_map('trim', explode(',', $res['Actors']))   : [],
        ];
    }
}
