<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sakila\Film;
use App\Models\Sakila\Inventory;
use App\Models\Sakila\Store;

class CatalogUIController extends Controller
{
    // GET /catalog
    public function index(Request $req)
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
                // total de copias (por tienda si aplica)
                'inventories as total_copies' => function ($qq) use ($storeId) {
                    if ($storeId) $qq->where('store_id', $storeId);
                },
                // copias disponibles ahora (inventarios sin renta abierta)
                'inventories as available_copies' => function ($qq) use ($storeId) {
                    if ($storeId) $qq->where('store_id', $storeId);
                    $qq->whereDoesntHave('rentals', function ($r) {
                        $r->whereNull('return_date');
                    });
                },
            ]);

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
            $q->whereHas('actors', function ($qq) use ($actor) {
                $qq->where('actor.first_name', 'like', "%{$actor}%")
                   ->orWhere('actor.last_name', 'like', "%{$actor}%");
            });
        }
        if ($req->boolean('inmediata')) {
            $q->having('available_copies', '>', 0);
        }

        $films  = $q->orderBy('title')->paginate(12)->withQueryString();
        $stores = Store::with('address')->orderBy('store_id')->get();

        return view('catalog.index', [
            'films'   => $films,
            'stores'  => $stores,
            'filters' => $data,
        ]);
    }

    // GET /catalog/film/{id}
    public function show(int $id)
    {
        $film = Film::with(['language','categories','actors'])->findOrFail($id);

        $inventarios = Inventory::with(['store.address'])
            ->where('film_id', $id)
            ->withCount('openRentals')
            ->get();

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

        return view('catalog.show', [
            'film'           => $film,
            'disponibilidad' => $disponibilidad,
        ]);
    }
}
