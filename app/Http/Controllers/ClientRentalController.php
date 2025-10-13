<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Sakila\Rental;
use App\Models\Sakila\Film;
use App\Models\Sakila\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ClientRentalController extends Controller
{
    /**
     * Mostrar catálogo de películas disponibles para rentar
     */
    public function catalog(Request $request)
    {
        $query = Film::with(['categories', 'language', 'inventories' => function($q) {
            $q->available();
        }]);

        // Filtro de búsqueda
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filtro por categoría
        if ($request->filled('category')) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('category_id', $request->category);
            });
        }

        // Filtro por año
        if ($request->filled('year')) {
            $query->where('release_year', $request->year);
        }

        // Filtro por rating
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        // Solo películas con inventario disponible
        $query->whereHas('inventories', function($q) {
            $q->available();
        });

        $films = $query->orderBy('title')->paginate(12);

        // Obtener categorías para filtros
        $categories = \App\Models\Sakila\Category::orderBy('name')->get();
        $years = Film::distinct()->orderBy('release_year', 'desc')->pluck('release_year');
        $ratings = Film::distinct()->orderBy('rating')->pluck('rating');

        $this->logActivity('other', 'Navegó por el catálogo de películas');

        return view('client.catalog', compact('films', 'categories', 'years', 'ratings'));
    }

    /**
     * Ver detalles de una película
     */
    public function showFilm(Film $film)
    {
        $film->load(['categories', 'language', 'actors', 'inventories' => function($q) {
            $q->available()->with('store');
        }]);

        // Verificar si el cliente tiene rentas pendientes
        $user = Auth::user();
        $hasPendingRentals = false;
        $pendingCount = 0;

        if ($user->customer_id) {
            $pendingCount = Rental::where('customer_id', $user->customer_id)
                ->whereNull('return_date')
                ->count();
            $hasPendingRentals = $pendingCount > 0;
        }

        // Verificar disponibilidad
        $availableCount = $film->inventories->count();

        $this->logActivity('other', "Vio detalles de película: {$film->title}");

        return view('client.film-detail', compact('film', 'hasPendingRentals', 'pendingCount', 'availableCount'));
    }

    /**
     * Confirmar renta de una película
     */
    public function confirmRental(Request $request, Film $film)
    {
        $user = Auth::user();

        // Validar que el usuario tenga customer_id
        if (!$user->customer_id) {
            return redirect()->route('profile')
                ->with('error', 'Debes completar tu perfil de cliente antes de rentar películas.');
        }

        // VALIDACIÓN 1: Verificar si tiene rentas pendientes
        $pendingRentals = Rental::where('customer_id', $user->customer_id)
            ->whereNull('return_date')
            ->with(['inventory.film'])
            ->get();

        if ($pendingRentals->count() > 0) {
            return view('client.rental-blocked', [
                'pendingRentals' => $pendingRentals,
                'film' => $film
            ]);
        }

        // VALIDACIÓN 2: Verificar disponibilidad
        $inventory = Inventory::where('film_id', $film->film_id)
            ->available()
            ->with('store')
            ->first();

        if (!$inventory) {
            return redirect()->route('client.catalog')
                ->with('error', 'Lo sentimos, no hay copias disponibles de esta película en este momento.');
        }

        // Mostrar página de confirmación
        return view('client.rental-confirm', compact('film', 'inventory'));
    }

    /**
     * Procesar la renta
     */
    public function processRental(Request $request, Film $film)
    {
        $user = Auth::user();

        // Validar que tenga customer_id
        if (!$user->customer_id) {
            return redirect()->route('profile')
                ->with('error', 'Debes completar tu perfil antes de rentar.');
        }

        try {
            DB::beginTransaction();

            // Verificar nuevamente disponibilidad (doble verificación por concurrencia)
            $inventory = Inventory::where('film_id', $film->film_id)
                ->available()
                ->lockForUpdate()
                ->first();

            if (!$inventory) {
                DB::rollBack();
                return redirect()->route('client.catalog')
                    ->with('error', 'Lo sentimos, la película ya no está disponible.');
            }

            // Verificar que no tenga rentas pendientes
            $hasPending = Rental::where('customer_id', $user->customer_id)
                ->whereNull('return_date')
                ->exists();

            if ($hasPending) {
                DB::rollBack();
                return redirect()->route('client.my-rentals')
                    ->with('error', 'Tienes rentas pendientes. Debes devolverlas antes de rentar nuevas películas.');
            }

            // Obtener staff para la tienda (puede ser el primero disponible o uno específico)
            $staff = \App\Models\Sakila\Staff::where('store_id', $inventory->store_id)
                ->where('active', 1)
                ->first();

            if (!$staff) {
                DB::rollBack();
                return redirect()->back()
                    ->with('error', 'No hay personal disponible en este momento.');
            }

            // Crear la renta
            $rental = Rental::create([
                'rental_date' => now(),
                'customer_id' => $user->customer_id,
                'inventory_id' => $inventory->inventory_id,
                'staff_id' => $staff->staff_id,
                'return_date' => null,
                'last_update' => now(),
            ]);

            DB::commit();

            $this->logActivity(
                'rental_create',
                "Cliente rentó película: {$film->title}",
                [
                    'rental_id' => $rental->rental_id,
                    'film_id' => $film->film_id,
                    'film_title' => $film->title,
                    'inventory_id' => $inventory->inventory_id,
                ],
                'info'
            );

            return redirect()->route('client.rental-success', $rental->rental_id)
                ->with('success', '¡Renta realizada exitosamente!');

        } catch (\Exception $e) {
            DB::rollBack();

            $this->logActivity(
                'rental_create',
                "Error al intentar rentar película: {$film->title}",
                ['error' => $e->getMessage()],
                'error'
            );

            return redirect()->back()
                ->with('error', 'Ocurrió un error al procesar tu renta. Intenta nuevamente.');
        }
    }

    /**
     * Página de éxito después de rentar
     */
    public function rentalSuccess($rentalId)
    {
        $rental = Rental::with(['inventory.film', 'inventory.store'])
            ->where('rental_id', $rentalId)
            ->where('customer_id', Auth::user()->customer_id)
            ->firstOrFail();

        return view('client.rental-success', compact('rental'));
    }

    /**
     * Ver mis rentas
     */
    public function myRentals(Request $request)
    {
        $user = Auth::user();

        if (!$user->customer_id) {
            return redirect()->route('profile')
                ->with('error', 'Debes completar tu perfil de cliente.');
        }

        $query = Rental::with(['inventory.film', 'inventory.store', 'staff'])
            ->where('customer_id', $user->customer_id);

        // Filtro por estado
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'returned') {
                $query->returned();
            }
        }

        $rentals = $query->orderBy('rental_date', 'desc')->paginate(10);

        // Estadísticas
        $stats = [
            'total' => Rental::where('customer_id', $user->customer_id)->count(),
            'active' => Rental::where('customer_id', $user->customer_id)->active()->count(),
            'returned' => Rental::where('customer_id', $user->customer_id)->returned()->count(),
        ];

        $this->logActivity('other', 'Visualizó sus rentas');

        return view('client.my-rentals', compact('rentals', 'stats'));
    }

    /**
     * Ver detalles de una renta específica
     */
    public function showRental(Rental $rental)
    {
        // Verificar que la renta pertenece al cliente autenticado
        if ($rental->customer_id !== Auth::user()->customer_id) {
            abort(403, 'No tienes acceso a esta renta.');
        }

        $rental->load(['inventory.film', 'inventory.store', 'staff', 'payments']);

        $this->logActivity('other', "Vio detalles de renta #{$rental->rental_id}");

        return view('client.rental-detail', compact('rental'));
    }

    /**
     * Log de actividad
     */
    private function logActivity(string $actionType, string $description, array $properties = [], string $severity = 'info')
    {
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action_type' => $actionType,
                'action_name' => $description,
                'description' => $description,
                'properties' => json_encode($properties),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'url' => request()->fullUrl(),
                'method' => request()->method(),
                'severity' => $severity,
            ]);
        }
    }
}