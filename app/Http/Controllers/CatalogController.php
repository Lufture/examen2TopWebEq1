<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sakila\Film;
use App\Models\Sakila\Inventory;

class CatalogController extends Controller
{
    /**
     * 1) Buscar películas disponibles (con conteo de copias).
     * GET /api/sakila/disponibles?store_id=1&titulo=...&categoria=...&actor=...&idioma=...&inmediata=1
     */
    public function buscarDisponibles(Request $req)
    {
        $data = $req->validate([
            'store_id'  => ['nullable','integer','min:1'],
            'titulo'    => ['nullable','string','max:150'],
            'categoria' => ['nullable','string','max:60'],
            'actor'     => ['nullable','string','max:80'],
            'idioma'    => ['nullable','string','max:40'],
            'inmediata' => ['nullable','boolean'],
        ]);

        $storeId = $data['store_id'] ?? null;

        $q = Film::query()
            ->with('language')
            ->withCount([
                // Total de copias (por tienda si se especifica)
                'inventories as total_copies' => function ($qq) use ($storeId) {
                    if ($storeId) $qq->where('store_id', $storeId);
                },
                // Copias disponibles ahora (inventarios sin renta abierta)
                'inventories as available_copies' => function ($qq) use ($storeId) {
                    if ($storeId) $qq->where('store_id', $storeId);
                    $qq->whereDoesntHave('rentals', function ($r) {
                        $r->whereNull('return_date');
                    });
                },
            ]);

        // --- Filtros ---
        if (!empty($data['titulo'])) {
            $q->where('title', 'like', '%'.$data['titulo'].'%');
        }
        if (!empty($data['idioma'])) {
            $idioma = $data['idioma'];
            $q->whereHas('language', fn($qq) => $qq->where('name', 'like', "%{$idioma}%"));
        }
        if (!empty($data['categoria'])) {
            $cat = $data['categoria'];
            $q->whereHas('categories', fn($qq) => $qq->where('name', 'like', "%{$cat}%"));
        }
        if (!empty($data['actor'])) {
            $actor = $data['actor'];
            // usaremos first_name / last_name para evitar CONCAT
            $q->whereHas('actors', function ($qq) use ($actor) {
                $qq->where('actor.first_name', 'like', "%{$actor}%")
                   ->orWhere('actor.last_name', 'like', "%{$actor}%");
            });
        }

        // Solo disponibilidad inmediata si lo piden
        if ($req->boolean('inmediata')) {
            $q->having('available_copies', '>', 0); // MySQL permite alias en HAVING
        }

        return $q->orderBy('title')->paginate(15);
    }

    /**
     * 2) Atajo: SOLO disponibilidad inmediata.
     * GET /api/sakila/disponibles/inmediata?store_id=1&titulo=...
     */
    public function buscarDisponiblesInmediata(Request $req)
    {
        $req->merge(['inmediata' => true]);
        return $this->buscarDisponibles($req);
    }

    /**
     * 3) Ver detalles completos de película + disponibilidad por tienda.
     * GET /api/sakila/film/{id}/detalles
     */
    public function detalles(int $id)
    {
        $film = Film::with(['language','categories','actors'])->find($id);

        if (!$film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        // Inventarios por tienda y conteo de rentas abiertas
        $inventarios = Inventory::with(['store.address'])
            ->where('film_id', $id)
            ->withCount('openRentals')     // agrega 'open_rentals_count'
            ->get();

        // Agrupar por tienda
        $disponibilidad = $inventarios
            ->groupBy('store_id')
            ->map(function ($group) {
                $total     = $group->count();
                $available = $group->where('open_rentals_count', 0)->count();
                $store     = optional($group->first()->store);
                $address   = optional($store->address)->address;

                return [
                    'store_id'         => $store?->store_id,
                    'store_address'    => $address,
                    'total_copies'     => $total,
                    'available_copies' => $available,
                ];
            })
            ->values();

        return response()->json([
            'film'           => $film,
            'disponibilidad' => $disponibilidad,
        ]);
    }
}
