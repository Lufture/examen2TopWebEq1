<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Customer;
use App\Models\Pelicula;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RentalController extends Controller
{

    /**
     * Display a listing of the rentals.
     */
    public function index(Request $request)
    {
        $query = Rental::with(['customer', 'staff', 'inventory.film']);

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

        if ($request->filled('date_from')) {
            $query->whereDate('rental_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('rental_date', '<=', $request->date_to);
        }

        // Solo mostrar rentas de la tienda del empleado (si no es admin)
        $user = Auth::user();
        if ($user->role !== 'administrador' && $user->staff_id) {
            $staff = \App\Models\Staff::find($user->staff_id);
            if ($staff) {
                $query->byStore($staff->store_id);
            }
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
        $customers = Customer::where('active', 1)->orderBy('last_name')->get();
        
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
            'inventory_id' => 'required|exists:inventory,inventory_id',
            'staff_id' => 'required|exists:staff,staff_id',
        ]);

        $rental = Rental::create([
            'rental_date' => now(),
            'customer_id' => $request->customer_id,
            'inventory_id' => $request->inventory_id,
            'staff_id' => $request->staff_id,
        ]);

        $this->logActivity(
            'create', 
            "Creó nueva renta #{$rental->rental_id}",
            ['rental_id' => $rental->rental_id, 'customer_id' => $request->customer_id]
        );

        return redirect()->route('rentals.index')
            ->with('success', 'Renta creada exitosamente.');
    }

    /**
     * Display the specified rental.
     */
    public function show(Rental $rental)
    {
        $rental->load(['customer', 'staff', 'inventory.film', 'payment']);
        
        $this->logActivity(
            'view', 
            "Visualizó detalles de renta #{$rental->rental_id}",
            ['rental_id' => $rental->rental_id]
        );

        return view('rentals.show', compact('rental'));
    }

    /**
     * Show the form for editing the specified rental.
     */
    public function edit(Rental $rental)
    {
        $customers = Customer::where('active', 1)->orderBy('last_name')->get();
        
        $this->logActivity(
            'view', 
            "Accedió al formulario de edición de renta #{$rental->rental_id}",
            ['rental_id' => $rental->rental_id]
        );

        return view('rentals.edit', compact('rental', 'customers'));
    }

    /**
     * Update the specified rental in storage.
     */
    public function update(Request $request, Rental $rental)
    {
        $request->validate([
            'rental_date' => 'required|date|before_or_equal:now',
            'customer_id' => 'required|exists:customer,customer_id',
            'inventory_id' => 'required|exists:inventory,inventory_id',
            'staff_id' => 'required|exists:staff,staff_id',
            'return_date' => 'nullable|date',
            'mark_returned' => 'nullable|boolean',
        ]);

        $oldData = $rental->toArray();
        
        $updateData = $request->only(['rental_date', 'customer_id', 'inventory_id', 'staff_id', 'return_date']);
        
        // Si mark_returned está marcado y no hay return_date, establecer la fecha actual
        if ($request->mark_returned && !$rental->return_date) {
            $updateData['return_date'] = now();
        }
        
        // Siempre actualizar last_update
        $updateData['last_update'] = now();
        
        $rental->update($updateData);

        $this->logActivity(
            'update', 
            "Actualizó renta #{$rental->rental_id}",
            [
                'old_data' => $oldData,
                'new_data' => $rental->fresh()->toArray(),
                'marked_returned' => $request->mark_returned ? true : false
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
     * Mark a rental as returned.
     */
    public function markAsReturned(Rental $rental)
    {
        if ($rental->return_date) {
            return redirect()->back()
                ->with('warning', 'Esta renta ya fue marcada como devuelta.');
        }

        $rental->update([
            'return_date' => now(),
            'last_update' => now()
        ]);

        $this->logActivity(
            'update',
            "Marcó renta #{$rental->rental_id} como devuelta",
            [
                'rental_id' => $rental->rental_id,
                'customer_id' => $rental->customer_id,
                'return_date' => $rental->return_date
            ],
            'info'
        );

        return redirect()->back()
            ->with('success', "Renta #{$rental->rental_id} marcada como devuelta exitosamente.");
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
        $query = Pelicula::query();

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('titulo', 'like', "%{$buscar}%")
                  ->orWhere('descripcion', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        if ($request->filled('anio')) {
            $query->where('anio', $request->anio);
        }

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $peliculas = $query->orderBy('titulo')->paginate(12);

        $this->logActivity('view', 'Navegó por el catálogo de películas');

        return view('rentals.catalog', compact('peliculas'));
    }

    /**
     * Log activity for controller actions.
     */
    private function logActivity(string $actionType, string $description, array $properties = [], string $severity = 'info')
    {
        if (Auth::check()) {
            ActivityLog::createLog([
                'action_type' => $actionType === 'view' ? 'other' : $actionType,
                'action_name' => $description,
                'description' => $description,
                'properties' => $properties,
                'severity' => $severity,
            ]);
        }
    }
}
