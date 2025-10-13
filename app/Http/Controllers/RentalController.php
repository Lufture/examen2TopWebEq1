<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Sakila\Rental;
use App\Models\Sakila\Customer;
use App\Models\Sakila\Film;
use App\Models\Sakila\Inventory;
use App\Models\Sakila\Staff;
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
            $staff = Staff::find($user->staff_id);
            if ($staff) {
                $query->byStore($staff->store_id);
            }
        }

        $rentals = $query->with(['customer', 'staff', 'inventory.film'])
                        ->orderBy('rental_date', 'desc')
                        ->paginate(15);

        $this->logActivity('other', 'Visualizó lista de rentas');

        return view('rentals.index', compact('rentals'));
    }

    /**
     * Show the form for creating a new rental.
     */
    public function create()
    {
        $customers = Customer::where('active', 1)->orderBy('last_name')->get();
        
        // Obtener películas disponibles con inventario
        $films = Film::with(['inventories' => function($query) {
            $query->available(); // Solo inventario disponible
        }])
        ->whereHas('inventories', function($query) {
            $query->available(); // Solo películas que tienen inventario disponible
        })
        ->orderBy('title')
        ->get();
        
        // Obtener empleados activos
        $staff = Staff::where('active', 1)->orderBy('first_name')->get();

        $this->logActivity('other', 'Accedió al formulario de nueva renta');

        return view('rentals.create', compact('customers', 'films', 'staff'));
    }

    /**
     * Store a newly created rental in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customer,customer_id',
            'film_id' => 'required|exists:film,film_id',
            'staff_id' => 'required|exists:staff,staff_id',
        ]);

        // VALIDACIÓN 1: Verificar si el cliente tiene rentas pendientes
        $pendingRentals = Rental::where('customer_id', $request->customer_id)
            ->whereNull('return_date')
            ->count();

        if ($pendingRentals > 0) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'customer_id' => 'El cliente tiene ' . $pendingRentals . ' renta(s) pendiente(s). Debe devolver las películas antes de rentar nuevas.'
                ]);
        }

        // VALIDACIÓN 2: Buscar inventario disponible para la película
        $inventory = Inventory::where('film_id', $request->film_id)
            ->available()
            ->first();

        if (!$inventory) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'film_id' => 'No hay copias disponibles de esta película para rentar.'
                ]);
        }

        // VALIDACIÓN 3: Verificar que el staff esté activo
        $staff = Staff::find($request->staff_id);
        if (!$staff || !$staff->active) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'staff_id' => 'El empleado seleccionado no está activo.'
                ]);
        }

        // VALIDACIÓN 4: Verificar que el cliente esté activo
        $customer = Customer::find($request->customer_id);
        if (!$customer || !$customer->active) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'customer_id' => 'El cliente seleccionado no está activo.'
                ]);
        }

        // Si todas las validaciones pasan, crear la renta
        $rental = Rental::create([
            'rental_date' => now(),
            'customer_id' => $request->customer_id,
            'inventory_id' => $inventory->inventory_id,
            'staff_id' => $request->staff_id,
            'return_date' => null,
            'last_update' => now(),
        ]);

        $this->logActivity(
            'rental_create',
            "Creó nueva renta #{$rental->rental_id}",
            [
                'rental_id' => $rental->rental_id,
                'customer_id' => $request->customer_id,
                'film_id' => $request->film_id,
                'inventory_id' => $inventory->inventory_id,
                'film_title' => $inventory->film->title ?? 'Película no encontrada'
            ]
        );

        return redirect()->route('rentals.index')
            ->with('success', "Renta creada exitosamente. ID: {$rental->rental_id}");
    }

    /**
     * Display the specified rental.
     */
    public function show(Rental $rental)
    {
        $rental->load(['customer', 'staff', 'inventory.film', 'payment']);

        $this->logActivity(
            'other',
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
            'other',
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
            'other',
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
            'other',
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
            'rental_return',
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

        // Si no tiene customer_id asignado, intentar encontrar o crear el perfil
        if (!$user->customer_id) {
            // Buscar cliente por email
            $customer = \App\Models\Sakila\Customer::where('email', $user->email)->first();
            
            if ($customer) {
                // Si encontramos el cliente, vincularlo automáticamente
                \App\Models\User::where('id', $user->id)->update(['customer_id' => $customer->customer_id]);
                // Recargar el usuario
                $user = \App\Models\User::find($user->id);
                $this->logActivity('other', 'Perfil de cliente vinculado automáticamente');
            } else {
                // Buscar algún cliente por nombre similar
                $customerByName = \App\Models\Sakila\Customer::where('first_name', 'LIKE', '%' . explode(' ', $user->name)[0] . '%')
                    ->orWhere('last_name', 'LIKE', '%' . (explode(' ', $user->name)[1] ?? '') . '%')
                    ->first();
                
                if ($customerByName) {
                    // Si encontramos cliente por nombre, sugerir vinculación manual
                    return view('rentals.no-customer-profile', [
                        'user' => $user,
                        'suggested_customer' => $customerByName,
                        'message' => 'Encontramos un cliente similar en nuestro sistema. ¿Es tu perfil?'
                    ]);
                } else {
                    // Si no existe, mostrar mensaje amigable para completar perfil
                    return view('rentals.no-customer-profile', [
                        'user' => $user,
                        'message' => 'Para ver tus rentas, necesitas completar tu perfil de cliente.'
                    ]);
                }
            }
        }

        $rentals = Rental::with(['staff'])
            ->where('customer_id', $user->customer_id)
            ->orderBy('rental_date', 'desc')
            ->paginate(10);

        $this->logActivity('other', 'Visualizó sus propias rentas');

        return view('rentals.my-rentals', compact('rentals'));
    }

    /**
     * Show catalog for customers.
     */
    public function catalog(Request $request)
    {
        $query = Film::with(['categories', 'language']);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('title', 'like', "%{$buscar}%")
                  ->orWhere('description', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('categoria')) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('name', $request->categoria);
            });
        }

        if ($request->filled('anio')) {
            $query->where('release_year', $request->anio);
        }

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $films = $query->orderBy('title')->paginate(12);

        $this->logActivity('other', 'Navegó por el catálogo de películas');

        return view('rentals.catalog', compact('films'));
    }

    /**
     * Bulk return multiple rentals.
     */
    public function bulkReturn(Request $request)
    {
        $request->validate([
            'rental_ids' => 'required|array',
            'rental_ids.*' => 'exists:rental,rental_id'
        ]);

        $returnedCount = 0;
        $errors = [];

        foreach ($request->rental_ids as $rentalId) {
            $rental = Rental::find($rentalId);
            
            if ($rental && !$rental->return_date) {
                $rental->update([
                    'return_date' => now(),
                    'last_update' => now()
                ]);
                
                $this->logActivity(
                    'rental_return',
                    "Marcó renta #{$rental->rental_id} como devuelta (lote)",
                    ['rental_id' => $rental->rental_id],
                    'info'
                );
                
                $returnedCount++;
            } else {
                $errors[] = "Renta #{$rentalId} ya fue devuelta o no existe";
            }
        }

        $message = "Se devolvieron {$returnedCount} renta(s) exitosamente.";
        if (!empty($errors)) {
            $message .= " Errores: " . implode(', ', $errors);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Generate and download rental report.
     */
    public function generateReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'format' => 'in:csv,pdf'
        ]);

        $query = Rental::with(['customer', 'staff', 'inventory.film'])
            ->whereBetween('rental_date', [$request->start_date, $request->end_date]);

        $user = Auth::user();
        if ($user->role !== 'administrador' && $user->staff_id) {
            $staff = Staff::find($user->staff_id);
            if ($staff) {
                $query->byStore($staff->store_id);
            }
        }

        $rentals = $query->orderBy('rental_date', 'desc')->get();

        $this->logActivity(
            'other',
            "Generó reporte de rentas ({$request->start_date} - {$request->end_date})",
            [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_records' => $rentals->count()
            ]
        );

        if ($request->format === 'csv') {
            return $this->generateCSVReport($rentals, $request->start_date, $request->end_date);
        }

        // Para PDF podrías usar una librería como DomPDF
        return redirect()->back()->with('info', 'Funcionalidad de PDF en desarrollo');
    }

    /**
     * Generate CSV report.
     */
    private function generateCSVReport($rentals, $startDate, $endDate)
    {
        $filename = 'rental_report_' . $startDate . '_to_' . $endDate . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($rentals) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, [
                'ID Renta',
                'Cliente',
                'Película', 
                'Empleado',
                'Fecha Renta',
                'Fecha Devolución',
                'Estado',
                'Días Rentado'
            ]);

            // Data
            foreach ($rentals as $rental) {
                fputcsv($file, [
                    $rental->rental_id,
                    $rental->customer ? $rental->customer->first_name . ' ' . $rental->customer->last_name : 'N/A',
                    $rental->inventory->film->title ?? 'N/A',
                    $rental->staff ? $rental->staff->first_name . ' ' . $rental->staff->last_name : 'N/A',
                    $rental->rental_date->format('Y-m-d H:i:s'),
                    $rental->return_date ? $rental->return_date->format('Y-m-d H:i:s') : 'Pendiente',
                    $rental->status,
                    $rental->days_rented
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show customer validation page.
     */
    public function validateCustomer(Request $request)
    {
        $customerId = $request->get('customer_id');
        
        if (!$customerId) {
            return redirect()->route('rentals.create')
                ->with('error', 'Debe seleccionar un cliente');
        }

        $customer = Customer::find($customerId);
        if (!$customer) {
            return redirect()->route('rentals.create')
                ->with('error', 'Cliente no encontrado');
        }

        $pendingRentals = Rental::where('customer_id', $customerId)
            ->whereNull('return_date')
            ->with(['inventory.film'])
            ->get();

        $overdueRentals = $pendingRentals->filter(function($rental) {
            return $rental->isOverdue();
        });

        $canRent = $customer->active && $pendingRentals->count() === 0;

        return view('rentals.validate-customer', compact(
            'customer', 
            'pendingRentals', 
            'overdueRentals', 
            'canRent'
        ));
    }

    /**
     * Show available inventory for a film.
     */
    public function showInventory(Request $request)
    {
        $filmId = $request->get('film_id');
        $storeId = $request->get('store_id');

        if (!$filmId) {
            return redirect()->route('rentals.create')
                ->with('error', 'Debe seleccionar una película');
        }

        $film = Film::find($filmId);
        if (!$film) {
            return redirect()->route('rentals.create')
                ->with('error', 'Película no encontrada');
        }

        $query = Inventory::with(['film'])
            ->where('film_id', $filmId)
            ->available();

        if ($storeId) {
            $query->where('store_id', $storeId);
        }

        $availableInventory = $query->get();

        return view('rentals.show-inventory', compact(
            'film',
            'availableInventory',
            'storeId'
        ));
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
