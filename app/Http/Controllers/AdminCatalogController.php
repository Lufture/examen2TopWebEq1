<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Services\OmdbService;
use App\Services\SakilaMapper;
use App\Models\Sakila\Film;
use App\Models\Sakila\Language;
use App\Models\Sakila\Category;
use App\Models\Sakila\Actor;
use App\Models\Sakila\Inventory;
use App\Models\Sakila\Store;

class AdminCatalogController extends Controller
{
    // LISTADO + filtros + import rápido
    public function index(Request $req)
    {
        $q = Film::query()->with('language');

        if ($t = $req->query('titulo'))    $q->where('title', 'like', "%{$t}%");
        if ($y = $req->query('anio'))      $q->where('release_year', (int)$y);
        if ($l = $req->query('idioma'))    $q->whereHas('language', fn($qq)=>$qq->where('name','like',"%{$l}%"));
        if ($c = $req->query('categoria')) $q->whereHas('categories', fn($qq)=>$qq->where('name','like',"%{$c}%"));

        $films = $q->orderBy('title')->paginate(12)->withQueryString();

        return view('admin.catalog.index', [
            'films'   => $films,
            'filters' => $req->only(['titulo','anio','idioma','categoria']),
        ]);
    }

    // FORM NUEVA
    public function create()
    {
        return view('admin.catalog.create', [
            'languages'  => Language::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    // GUARDAR NUEVA (manual)
    public function store(Request $req)
    {
        $data = $req->validate([
            'title'        => ['required','string','max:255'],
            'release_year' => ['nullable','integer','min:1900','max:2100'],
            'language'     => ['required','string','max:20'],     // nombre de idioma
            'length'       => ['nullable','integer','min:1','max:999'],
            'rating'       => ['nullable','string','max:5'],      // G, PG, PG-13, R, NC-17
            'description'  => ['nullable','string','max:65535'],
            'categories'   => ['nullable','array'],
            'categories.*' => ['string','max:25'],
            'actors'       => ['nullable','string','max:500'],    // "Name Surname, Other Actor"
        ]);

        $languageId = $this->getOrCreateLanguage($data['language']);

        $film = new Film();
        $film->title        = $data['title'];
        $film->description  = $data['description'] ?? null;
        $film->release_year = $data['release_year'] ?? null;
        $film->language_id  = $languageId;
        $film->original_language_id = null;
        $film->rental_duration  = 3;
        $film->rental_rate      = 4.99;
        $film->length           = $data['length'] ?? null;
        $film->replacement_cost = 19.99;
        $film->rating           = $this->sanitizeRating($data['rating'] ?? null);
        $film->special_features = null;
        $film->last_update      = now();
        $film->save();

        // film_text si existe
        if (Schema::connection($film->getConnectionName())->hasTable('film_text')) {
            DB::table('film_text')->updateOrInsert(
                ['film_id' => $film->film_id],
                ['title' => $film->title, 'description' => $film->description]
            );
        }

        // categorías
        $catIds = collect($data['categories'] ?? [])
            ->map(fn($n)=>$this->getOrCreateCategory($n))
            ->values()->all();
        if (!empty($catIds)) $film->categories()->sync($catIds);

        // actores (opcional)
        $this->syncActors($film, $data['actors'] ?? '');

        return redirect()->route('admin.catalog.edit', $film->film_id)
            ->with('ok','Película creada.');
    }

    // EDITAR
    public function edit(Film $film)
    {
        $film->load(['language','categories','actors']);
        return view('admin.catalog.edit', [
            'film'       => $film,
            'languages'  => Language::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'actors_str' => $film->actors->map(fn($a)=>$a->first_name.' '.$a->last_name)->implode(', '),
        ]);
    }

    // ACTUALIZAR
    public function update(Request $req, Film $film)
    {
        $data = $req->validate([
            'title'        => ['required','string','max:255'],
            'release_year' => ['nullable','integer','min:1900','max:2100'],
            'language'     => ['required','string','max:20'],
            'length'       => ['nullable','integer','min:1','max:999'],
            'rating'       => ['nullable','string','max:5'],
            'description'  => ['nullable','string','max:65535'],
            'categories'   => ['nullable','array'],
            'categories.*' => ['string','max:25'],
            'actors'       => ['nullable','string','max:500'],
        ]);

        $languageId = $this->getOrCreateLanguage($data['language']);

        $film->fill([
            'title'        => $data['title'],
            'description'  => $data['description'] ?? null,
            'release_year' => $data['release_year'] ?? null,
            'language_id'  => $languageId,
            'length'       => $data['length'] ?? null,
            'rating'       => $this->sanitizeRating($data['rating'] ?? null),
            'last_update'  => now(),
        ])->save();

        if (Schema::connection($film->getConnectionName())->hasTable('film_text')) {
            DB::table('film_text')->updateOrInsert(
                ['film_id' => $film->film_id],
                ['title' => $film->title, 'description' => $film->description]
            );
        }

        $catIds = collect($data['categories'] ?? [])
            ->map(fn($n)=>$this->getOrCreateCategory($n))
            ->values()->all();
        $film->categories()->sync($catIds);

        $this->syncActors($film, $data['actors'] ?? '');

        return back()->with('ok','Película actualizada.');
    }

    // IMPORTAR DESDE OMDb (por título); crea/actualiza y redirige a editar
    public function importFromOmdb(Request $req, OmdbService $omdb)
    {
        $data = $req->validate([
            'titulo' => ['required','string','max:150'],
        ]);

        try {
            $om = $omdb->buscarPorTitulo($data['titulo']);
        } catch (\Throwable $e) {
            return back()->with('err', 'OMDb error: '.$e->getMessage())->withInput();
        }

        // upsert con transacción
        $film = DB::transaction(function () use ($om) {
            $languageId = $this->getOrCreateLanguage(mb_substr($om['idiomas'][0] ?? 'English', 0, 20));

            $film = Film::firstOrNew([
                'title'        => $om['titulo'],
                'release_year' => isset($om['anio']) ? (int)$om['anio'] : null,
            ]);

            $film->fill([
                'description'       => $om['sinopsis'] ?? null,
                'language_id'       => $languageId,
                'original_language_id' => null,
                'rental_duration'   => 3,
                'rental_rate'       => 4.99,
                'length'            => isset($om['duracion_min']) ? (int)$om['duracion_min'] : null,
                'replacement_cost'  => 19.99,
                'rating'            => SakilaMapper::mapRating($om['rated'] ?? null),
                'special_features'  => null,
                'last_update'       => now(),
            ])->save();

            if (Schema::connection($film->getConnectionName())->hasTable('film_text')) {
                DB::table('film_text')->updateOrInsert(
                    ['film_id' => $film->film_id],
                    ['title' => $film->title, 'description' => $film->description]
                );
            }

            // categorías
            $catIds = collect($om['categorias'] ?? [])
                ->map(fn($n)=>$this->getOrCreateCategory($n))
                ->values()->all();
            if (!empty($catIds)) $film->categories()->sync($catIds);

            // actores
            $this->syncActors($film, implode(', ', $om['actores'] ?? []));

            return $film;
        });

        return redirect()->route('admin.catalog.edit', $film->film_id)
            ->with('ok','Importado desde OMDb.');
    }

    // TODA ESTA SECCIÓN LA PODEMOS SEPARAR EN OTROS CONTROLADORES
    // ===========================================================

    // INVENTARIO: pantalla
    public function inventory(Film $film)
    {
        $stores = Store::with('address')->orderBy('store_id')->get();

        // conteos actuales por tienda
        $perStore = Inventory::withCount('openRentals')
            ->where('film_id', $film->film_id)
            ->get()
            ->groupBy('store_id')
            ->map(fn($g)=>[
                'total'     => $g->count(),
                'available' => $g->where('open_rentals_count', 0)->count(),
            ]);

        return view('admin.catalog.inventory', compact('film','stores','perStore'));
    }

    // INVENTARIO: actualizar totales por tienda (ajuste seguro)
    public function inventoryUpdate(Request $req, Film $film)
    {
        $payload = $req->validate([
            'stores'   => ['required','array'],
            'stores.*' => ['integer','min:0','max:500'], // total deseado
        ]);

        DB::transaction(function () use ($film, $payload) {
            foreach ($payload['stores'] as $storeId => $desired) {
                $desired = (int)$desired;

                $inv = Inventory::where('film_id', $film->film_id)
                    ->where('store_id', $storeId)
                    ->withCount('openRentals')
                    ->get();

                $current   = $inv->count();
                $available = $inv->where('open_rentals_count', 0)->count();
                $open      = $current - $available;

                if ($desired < $open) {
                    abort(422, "Tienda #{$storeId}: no puedes bajar a {$desired}; hay {$open} rentas abiertas.");
                }

                if ($desired > $current) {
                    // insertar faltantes
                    $toAdd = $desired - $current;
                    for ($i=0; $i<$toAdd; $i++) {
                        Inventory::create([
                            'film_id'     => $film->film_id,
                            'store_id'    => $storeId,
                            'last_update' => now(),
                        ]);
                    }
                } elseif ($desired < $current) {
                    // eliminar copias no rentadas
                    $toRemove = $current - $desired;
                    $removables = Inventory::where('film_id', $film->film_id)
                        ->where('store_id', $storeId)
                        ->whereDoesntHave('openRentals')
                        ->limit($toRemove)
                        ->pluck('inventory_id');

                    if ($removables->count() < $toRemove) {
                        abort(422, "Tienda #{$storeId}: no hay suficientes copias libres para remover ({$removables->count()}/{$toRemove}).");
                    }

                    DB::table('inventory')->whereIn('inventory_id', $removables)->delete();
                }
            }
        });

        return back()->with('ok', 'Inventario actualizado.');
    }

    // CATEGORÍAS: listado + alta rápida
    public function categories()
    {
        return view('admin.catalog.categories', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function categoryStore(Request $req)
    {
        $data = $req->validate(['name' => ['required','string','max:25']]);
        $this->getOrCreateCategory($data['name']);
        return back()->with('ok','Categoría registrada.');
    }

    // IDIOMAS: listado + alta rápida
    public function languages()
    {
        return view('admin.catalog.languages', [
            'languages' => Language::orderBy('name')->get(),
        ]);
    }

    public function languageStore(Request $req)
    {
        $data = $req->validate(['name' => ['required','string','max:20']]);
        $this->getOrCreateLanguage($data['name']);
        return back()->with('ok','Idioma registrado.');
    }

    // ---------- Helpers ----------
    private function getOrCreateLanguage(string $name): int
    {
        $name = mb_substr(trim($name), 0, 20);
        return (int) (Language::where('name',$name)->value('language_id')
            ?? Language::insertGetId(['name'=>$name,'last_update'=>now()]));
    }

    private function getOrCreateCategory(string $name): int
    {
        $name = trim($name);
        return (int) (Category::where('name',$name)->value('category_id')
            ?? Category::insertGetId(['name'=>$name,'last_update'=>now()]));
    }

    private function syncActors(Film $film, string $actorsCsv): void
    {
        $names = collect(explode(',', $actorsCsv))
            ->map(fn($s)=>trim($s))
            ->filter()
            ->unique();

        if ($names->isEmpty()) { $film->actors()->detach(); return; }

        $ids = $names->map(function ($full) {
            $parts = preg_split('/\s+/', $full, 2);
            $first = mb_strtoupper($parts[0] ?? $full);
            $last  = mb_strtoupper($parts[1] ?? '-');
            $id = Actor::where('first_name',$first)->where('last_name',$last)->value('actor_id');
            if (!$id) {
                $id = Actor::insertGetId([
                    'first_name'=>$first,'last_name'=>$last,'last_update'=>now(),
                ]);
            }
            return (int)$id;
        })->values()->all();

        $film->actors()->sync($ids);
    }

    private function sanitizeRating(?string $r): string
    {
        if (!$r) return 'PG-13';
        $r = strtoupper(trim($r));
        $map = ['PG13'=>'PG-13','PG_13'=>'PG-13','PG- 13'=>'PG-13'];
        if (isset($map[$r])) $r = $map[$r];
        $valid = ['G','PG','PG-13','R','NC-17'];
        return in_array($r,$valid,true) ? $r : 'PG-13';
    }
}
