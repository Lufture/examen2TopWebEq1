<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Customer;
use App\Models\Pelicula;
use App\Traits\Loggable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RentalController extends Controller
{
    use Loggable;

    /**
     * Display a listing of the rentals.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Rental::with(['customer', 'staff']);

        // Si es empleado, solo ver rentas de su tienda
        if ($user->role === 'empleado') {
            $query->byStore($user->store_id);
        }

        // Filtros
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'active':
                    $query->active();
                    break;
                case 'returned':
                    $query->returned();
                    break;
                case 'overdue':
                    $query->active()->where('rental_date', '<', now()->subDays(3));
                    break;
            }
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        $rentals = $query->orderBy('rental_date', 'desc')->paginate(15);

        $this->logActivity('view', 'Visualizó lista de rentas');

        return view('rentals.index', compact('rentals'));
    }

    /**
     * Show the form for creating a new rental.
     */
    public function create()
    {
        $customers = Customer::active()->orderBy('first_name')->get();
        
        $this->logActivity('view', 'Accedió al formulario de nueva renta');

        return view('rentals.create', compact('customers'));
    }

    /**
     * Store a newly created rental in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customer,customer_id',
            'inventory_id' => 'required|integer',
        ]);

        $rental = Rental::create([
            'customer_id' => $request->customer_id,
            'inventory_id' => $request->inventory_id,
            'staff_id' => Auth::user()->staff_id,
            'rental_date' => now(),
        ]);

        $customer = Customer::find($request->customer_id);
        
        $this->logActivity(
            'create', 
            "Creó nueva renta para cliente {$customer->full_name}",
            ['rental_id' => $rental->rental_id]
        );

        return redirect()->route('rentals.index')
            ->with('success', 'Renta creada exitosamente.');
    }

    /**
     * Display the specified rental.
     */
    public function show(Rental $rental)
    {
        $rental->load(['customer', 'staff']);

        $this->logActivity(
            'view', 
            "Visualizó detalles de renta #{$rental->rental_id}"
        );

        return view('rentals.show', compact('rental'));
    }

    /**
     * Show the form for editing the specified rental.
     */
    public function edit(Rental $rental)
    {
        $customers = Customer::active()->orderBy('first_name')->get();

        $this->logActivity(
            'view', 
            "Accedió al formulario de edición de renta #{$rental->rental_id}"
        );

        return view('rentals.edit', compact('rental', 'customers'));
    }

    /**
     * Update the specified rental in storage.
     */
    public function update(Request $request, Rental $rental)
    {
        $request->validate([
            'customer_id' => 'required|exists:customer,customer_id',
            'return_date' => 'nullable|date',
        ]);

        $oldData = $rental->toArray();
        
        $rental->update($request->only(['customer_id', 'return_date']));

        $this->logActivity(
            'update', 
            "Actualizó renta #{$rental->rental_id}",
            [
                'old_data' => $oldData,
                'new_data' => $rental->fresh()->toArray()
            ]
        );

        return redirect()->route('rentals.index')
            ->with('success', 'Renta actualizada exitosamente.');
    }

    /**
     * Remove the specified rental from storage.
     */
    public function destroy(Rental $rental)
    {
        $rentalId = $rental->rental_id;
        $rental->delete();

        $this->logActivity(
            'delete', 
            "Eliminó renta #{$rentalId}",
            ['deleted_rental_id' => $rentalId],
            'warning'
        );

        return redirect()->route('rentals.index')
            ->with('success', 'Renta eliminada exitosamente.');
    }

    /**
     * Show my rentals for customers.
     */
    public function myRentals()
    {
        $user = Auth::user();
        
        if (!$user->customer_id) {
            abort(403, 'No tienes un perfil de cliente asociado.');
        }

        $rentals = Rental::with(['staff'])
            ->where('customer_id', $user->customer_id)
            ->orderBy('rental_date', 'desc')
            ->paginate(10);

        $this->logActivity('view', 'Visualizó sus propias rentas');

        return view('rentals.my-rentals', compact('rentals'));
    }

    /**
     * Show catalog for customers.
     */
    public function catalog(Request $request)
    {
        $query = Pelicula::with(['categorias', 'idiomas', 'actores']);

        // Filtros de búsqueda
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titulo', 'like', "%{$search}%")
                  ->orWhere('sinopsis', 'like', "%{$search}%");
            });
        }

        if ($request->filled('categoria')) {
            $query->whereHas('categorias', function($q) use ($request) {
                $q->where('categorias.id', $request->categoria);
            });
        }

        if ($request->filled('anio')) {
            $query->where('anio', $request->anio);
        }

        $peliculas = $query->orderBy('titulo')->paginate(12);

        $this->logActivity('view', 'Navegó por el catálogo de películas');

        return view('rentals.catalog', compact('peliculas'));
    }
}