<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Sakila\Store;
use App\Models\Sakila\Customer;
use App\Models\Sakila\Rental;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;

class CustomerController extends Controller
{

    public function index(Request $request)
    {
        $user  = Auth::user();
        $query = Customer::with('store');

        // --- Resolver tienda efectiva (opcional) ---
        $effectiveStoreId = null;
        if ($user?->role === 'empleado' && $user?->store_id) {
            $effectiveStoreId = (int) $user->store_id;
        } elseif ($request->filled('store_id')) {
            $effectiveStoreId = (int) $request->store_id;
        }
        $query->when($effectiveStoreId, fn($q, $sid) => $q->where('store_id', $sid));

        // --- Filtros ---
        // 1) nombre / search (ambos soportados)
        $nombre = trim((string)$request->query('nombre', ''));
        $search = trim((string)$request->query('search', ''));
        $nameTerm = $nombre !== '' ? $nombre : $search;

        if ($nameTerm !== '') {
            $term = "%{$nameTerm}%";
            $query->where(function ($q) use ($term) {
                $q->where('first_name', 'like', $term)
                    ->orWhere('last_name',  'like', $term)
                    // opcional: buscar nombre completo
                    ->orWhereRaw("CONCAT(first_name,' ',last_name) LIKE ?", [$term]);
            });
        }

        // 2) email
        if ($request->filled('email')) {
            $e = trim($request->email);
            $query->where('email', 'like', "%{$e}%");
        }

        // 3) store_id del formulario (solo si NO forzamos tienda por empleado)
        if (!$effectiveStoreId && $request->filled('store_id')) {
            $query->where('store_id', (int)$request->store_id);
        }

        // 4) activo (si lo usas)
        if ($request->filled('active')) {
            $query->where('active', $request->active === '1');
        }

        $perPage   = (int) $request->get('per_page', 15);
        $customers = $query->orderBy('first_name')
            ->paginate($perPage)
            ->withQueryString();

        // para el badge
        $currentStore = $effectiveStoreId
            ? Store::with('address')->find($effectiveStoreId)
            : null;

        $stores     = Store::with('address')->orderBy('store_id')->get(['store_id', 'address_id']);
        $isEmployee = ($user?->role === 'empleado');

        ActivityLog::createLog([
            'action_type' => 'other',
            'action_name' => 'Visualizar Clientes',
            'description' => 'Visualizó lista de clientes',
            'severity'    => 'info',
            'properties'  => ['filters' => $request->all()],
        ]);

        return view('customers.index', compact('customers', 'stores', 'isEmployee', 'currentStore'));
    }



    public function create()
    {
        $stores = Store::all();

        ActivityLog::createLog([
            'action_type' => 'other',
            'action_name' => 'Crear Cliente',
            'description' => 'Accedió al formulario de nuevo cliente',
            'severity' => 'info',
        ]);

        return view('customers.create', compact('stores'));
    }

    /**
     * Store a newly created customer in storage.
     */
    public function store(Request $request)
    {
        // Si el usuario es empleado y tiene store fija, la imponemos
        if (Auth::user()?->role === 'empleado' && Auth::user()?->store_id) {
            $request->merge(['store_id' => Auth::user()->store_id]);
        }

        $rules = [
            'store_id'   => ['required', 'integer', Rule::exists('store', 'store_id')],
            'first_name' => ['required', 'string', 'max:45'],
            'last_name'  => ['required', 'string', 'max:45'],
            'email'      => ['nullable', 'email', 'max:50', Rule::unique('customer', 'email')],
            'active'     => ['nullable', 'boolean'],

            // Camino A: address_id existente
            'address_id' => ['nullable', 'integer', Rule::exists('address', 'address_id')],

            // Camino B: crear dirección inline si NO viene address_id
            'address'     => ['required_without:address_id', 'nullable', 'string', 'max:50'],
            'address2'    => ['nullable', 'string', 'max:50'],
            'district'    => ['required_with:address', 'nullable', 'string', 'max:20'],
            'city_id'     => ['required_with:address', 'nullable', 'integer', Rule::exists('city', 'city_id')],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'phone'       => ['nullable', 'string', 'max:20'],
        ];

        // Por si en un futuro se agrega CURP a la tabla customer
        if (Schema::hasColumn('customer', 'curp')) {
            $rules['curp'] = [
                'nullable',
                'string',
                'max:18',
                'regex:/^[A-Z]{4}\d{6}[HM][A-Z]{5}\d{2}$/i',
                Rule::unique('customer', 'curp')
            ];
        }

        $data = $request->validate($rules);

        // Resolver address_id (usar el que llega o crear uno nuevo)
        $addressId = $data['address_id'] ?? null;

        if (!$addressId) {
            $payload = [
                'address'     => $data['address'],
                'address2'    => $data['address2'] ?? null,
                'district'    => $data['district'],
                'city_id'     => (int) $data['city_id'],
                'postal_code' => $data['postal_code'] ?? null,
                'phone'       => $data['phone'] ?? null,
                'last_update' => now(),
            ];
            // Si address.location es NOT NULL en el esquema, setea un POINT dummy
            if (Schema::hasColumn('address', 'location')) {
                $payload['location'] = DB::raw('POINT(0,0)');
            }

            $addressId = DB::table('address')->insertGetId($payload);
        }

        $customer = Customer::create([
            'store_id'    => (int) $data['store_id'],
            'first_name'  => $data['first_name'],
            'last_name'   => $data['last_name'],
            'email'       => $data['email'] ?? null,
            'address_id'  => $addressId,
            'active'      => array_key_exists('active', $data) ? (bool)$data['active'] : true,
            'create_date' => now(),
            'last_update' => now(),
            // 'curp'     => isset($data['curp']) ? strtoupper($data['curp']) : null, // para futura implementación
        ]);

        ActivityLog::createLog([
            'action_type' => 'other',
            'action_name' => 'Crear Cliente',
            'description' => "Creó nuevo cliente: {$customer->full_name}",
            'severity'    => 'info',
            'properties'  => ['customer_id' => $customer->customer_id],
        ]);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Cliente creado exitosamente.');
    }

    /**
     * Display the specified customer.
     */
    public function show(Customer $customer)
    {
        $customer->load(['store']);

        ActivityLog::createLog([
            'action_type' => 'other',
            'action_name' => 'Ver Cliente',
            'description' => "Visualizó detalles del cliente: {$customer->full_name}",
            'severity' => 'info',
        ]);

        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function edit(Customer $customer)
    {
        $stores = Store::all();

        ActivityLog::createLog([
            'action_type' => 'other',
            'action_name' => 'Editar Cliente',
            'description' => "Accedió al formulario de edición del cliente: {$customer->full_name}",
            'severity' => 'info',
        ]);

        return view('customers.edit', compact('customer', 'stores'));
    }

    /**
     * Update the specified customer in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'first_name' => 'required|string|max:45',
            'last_name' => 'required|string|max:45',
            'email' => 'required|email|unique:customer,email,' . $customer->customer_id . ',customer_id',
            'store_id' => 'required|exists:store,store_id',
            'address_id' => 'required|integer',
            'active' => 'boolean',
        ]);

        $oldData = $customer->toArray();

        $customer->update($request->only([
            'first_name',
            'last_name',
            'email',
            'store_id',
            'address_id',
            'active'
        ]));

        ActivityLog::createLog([
            'action_type' => 'user_update',
            'action_name' => 'Actualizar Cliente',
            'description' => "Actualizó cliente: {$customer->full_name}",
            'metadata' => [
                'old_data' => $oldData,
                'new_data' => $customer->fresh()->toArray()
            ],
            'severity' => 'info',
        ]);

        return redirect()->route('customers.index')
            ->with('success', 'Cliente actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        try {
            // Verificar si el cliente tiene rentas activas (sin devolver)
            $activeRentals = DB::table('rental')
                ->where('customer_id', $customer->customer_id)
                ->whereNull('return_date')
                ->count();

            if ($activeRentals > 0) {
                return redirect()->route('customers.index')
                    ->with('error', "No se puede eliminar el cliente {$customer->full_name}. Tiene {$activeRentals} renta(s) activa(s) sin devolver.");
            }

            // Verificar si tiene rentas devueltas (historial)
            $totalRentals = DB::table('rental')
                ->where('customer_id', $customer->customer_id)
                ->count();

            $totalPayments = DB::table('payment')
                ->where('customer_id', $customer->customer_id)
                ->count();

            if ($totalRentals > 0 || $totalPayments > 0) {
                // Cliente tiene historial, preguntar si desea eliminarlo
                return redirect()->route('customers.confirm-delete', $customer)
                    ->with('warning', "El cliente {$customer->full_name} tiene historial de {$totalRentals} renta(s) y {$totalPayments} pago(s). ¿Está seguro de eliminar todo su historial?");
            }

            // Cliente sin dependencias, eliminar directamente
            $customerName = $customer->full_name;
            $customer->delete();

            // Log the activity
            ActivityLog::createLog([
                'action' => 'user_delete',
                'description' => "Cliente {$customerName} eliminado exitosamente (sin historial)",
                'table_name' => 'customer',
                'record_id' => $customer->customer_id
            ]);

            return redirect()->route('customers.index')
                ->with('success', "Cliente {$customerName} eliminado exitosamente.");
        } catch (\Exception $e) {
            return redirect()->route('customers.index')
                ->with('error', 'Error al eliminar el cliente: ' . $e->getMessage());
        }
    }

    /**
     * Show confirmation page for customer deletion with dependencies.
     */
    public function confirmDelete(Customer $customer)
    {
        // Obtener información detallada de dependencias
        $rentals = DB::table('rental')
            ->where('customer_id', $customer->customer_id)
            ->get();

        $payments = DB::table('payment')
            ->where('customer_id', $customer->customer_id)
            ->get();

        $activeRentals = $rentals->whereNull('return_date');
        $returnedRentals = $rentals->whereNotNull('return_date');
        $totalAmount = $payments->sum('amount');

        return view('customers.confirm-delete', compact(
            'customer',
            'activeRentals',
            'returnedRentals',
            'payments',
            'totalAmount'
        ));
    }

    /**
     * Force delete customer with all dependencies.
     */
    public function forceDestroy(Customer $customer)
    {
        try {
            // Verificar nuevamente rentas activas
            $activeRentals = DB::table('rental')
                ->where('customer_id', $customer->customer_id)
                ->whereNull('return_date')
                ->count();

            if ($activeRentals > 0) {
                return redirect()->route('customers.index')
                    ->with('error', "No se puede eliminar el cliente. Aún tiene {$activeRentals} renta(s) activa(s).");
            }

            $customerName = $customer->full_name;
            $customerData = [
                'customer_id' => $customer->customer_id,
                'name' => $customerName,
                'email' => $customer->email
            ];

            // Eliminar en orden correcto para evitar violaciones de FK
            // 1. Eliminar pagos primero
            $deletedPayments = DB::table('payment')
                ->where('customer_id', $customer->customer_id)
                ->delete();

            // 2. Eliminar rentas (solo las devueltas)
            $deletedRentals = DB::table('rental')
                ->where('customer_id', $customer->customer_id)
                ->whereNotNull('return_date')
                ->delete();

            // 3. Finalmente eliminar el cliente
            $customer->delete();

            // Log the activity
            ActivityLog::createLog([
                'action' => 'user_delete',
                'description' => "Cliente {$customerName} y todo su historial eliminado: {$deletedRentals} rentas, {$deletedPayments} pagos",
                'table_name' => 'customer',
                'record_id' => $customerData['customer_id']
            ]);

            return redirect()->route('customers.index')
                ->with('success', "Cliente {$customerName} y todo su historial eliminado exitosamente ({$deletedRentals} rentas, {$deletedPayments} pagos).");
        } catch (\Exception $e) {
            return redirect()->route('customers.index')
                ->with('error', 'Error al eliminar el cliente y su historial: ' . $e->getMessage());
        }
    }

    /**
     * Toggle customer active status.
     */
    public function toggleStatus(Customer $customer)
    {
        try {
            $oldStatus = $customer->active;
            $customer->active = !$customer->active;
            $customer->save();

            // Log the activity
            ActivityLog::createLog([
                'action' => 'user_update',
                'description' => "Estado del cliente {$customer->full_name} cambiado de " .
                    ($oldStatus ? 'activo' : 'inactivo') . " a " .
                    ($customer->active ? 'activo' : 'inactivo'),
                'table_name' => 'customer',
                'record_id' => $customer->customer_id
            ]);

            $message = $customer->active ?
                "Cliente {$customer->full_name} activado correctamente." :
                "Cliente {$customer->full_name} desactivado correctamente.";

            return redirect()->route('customers.show', $customer)->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->route('customers.show', $customer)
                ->with('error', 'Error al cambiar el estado del cliente: ' . $e->getMessage());
        }
    }

    // Historial de rentas por sucursal con filtros
    public function rentalHistory(Request $req)
    {
        $data = $req->validate([
            'store_id'     => ['required', 'integer', Rule::exists('store', 'store_id')],
            'customer_id'  => ['nullable', 'integer', Rule::exists('customer', 'customer_id')],
            'email'        => ['nullable', 'email'],
            'nombre'       => ['nullable', 'string', 'max:90'],
            'fecha_inicio' => ['nullable', 'date'],
            'fecha_fin'    => ['nullable', 'date'],
        ]);

        $history = Rental::query()
            ->with([
                'inventory.film:film_id,title',
                'customer:customer_id,first_name,last_name,email',
            ])
            ->whereHas('inventory', fn($i) => $i->where('store_id', $data['store_id']))
            ->when($data['customer_id'] ?? null, fn($q, $v) => $q->where('customer_id', $v))
            ->when(($data['customer_id'] ?? null) === null && ($data['email'] ?? null),
                fn($q, $v) => $q->whereHas('customer', fn($c) => $c->where('email', $v))
            )
            ->when(($data['customer_id'] ?? null) === null && ($data['email'] ?? null) === null && ($data['nombre'] ?? null),
                fn($q, $v) => $q->whereHas('customer', fn($c) => $c->where('first_name', 'like', "%{$v}%")
                    ->orWhere('last_name', 'like', "%{$v}%"))
            )
            ->when($data['fecha_inicio'] ?? null, fn($q, $v) => $q->whereDate('rental_date', '>=', $v))
            ->when($data['fecha_fin'] ?? null,    fn($q, $v) => $q->whereDate('rental_date', '<=', $v))
            ->withSum('payments as paid_amount', 'amount')  // 👈 suma de pagos
            ->orderByDesc('rental_date')
            ->paginate(20)
            ->withQueryString();

        return $req->wantsJson()
            ? response()->json($history)
            : view('customers.history', compact('history'));
    }

    // AJAX: Validar duplicados por email o CURP (Por el momento no hay curp)
    // public function validateDuplicate(Request $req){}
}
