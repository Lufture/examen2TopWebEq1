<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportarCatalogoRequest;
use App\Http\Requests\BuscarCatalogoRequest;
use App\Models\Pelicula;
use App\Models\Categoria;
use App\Models\Actor;
use App\Models\Idioma;
use App\Services\OmdbService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;


class CatalogoController extends Controller
{
    // POST /api/catalogo/importar?titulo=...
    public function importar(ImportarCatalogoRequest $req, OmdbService $omdb)
    {
        $data = $omdb->buscarPorTitulo($req->input('titulo'));
        [$pelicula] = Pelicula::upsertFromOmdb($data);
        $pelicula->load(['categorias','idiomas','actores']);
        return response()->json($pelicula, 201);
    }

    // GET /api/catalogo/buscar?titulo=&categoria=&actor=&idioma=&page=
    public function buscar(BuscarCatalogoRequest $req)
    {
        $q = Pelicula::query()->with(['categorias','idiomas','actores']);

        if ($t = $req->input('titulo')) {
            $q->where('titulo', 'like', "%{$t}%");
        }
        if ($c = $req->input('categoria')) {
            $q->whereHas('categorias', fn($qq) => $qq->where('nombre','like',"%{$c}%"));
        }
        if ($a = $req->input('actor')) {
            $q->whereHas('actores', fn($qq) => $qq->where('nombre','like',"%{$a}%"));
        }
        if ($i = $req->input('idioma')) {
            $q->whereHas('idiomas', fn($qq) => $qq->where('nombre','like',"%{$i}%"));
        }

        // futuro: disponibilidad inmediata por sucursal cuando tengas inventario
        return $q->orderBy('titulo')->paginate(15);
    }

    // GET /api/catalogo/{pelicula}
    public function show(Pelicula $pelicula): JsonResponse
    {
        $pelicula->load(['categorias','idiomas','actores']);
        return response()->json($pelicula);
    }
}
