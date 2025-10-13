<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Sakila\Store;
use App\Models\Sakila\Customer;
use App\Models\Sakila\Rental;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;

class CustomerController extends Controller
{

    /**
     * Display a listing of the customers.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Customer::with(['store']);

        // Si es empleado, solo ver clientes de su tienda
        if ($user->role === 'empleado') {
            $query->byStore($user->store_id);
        }

        // Filtros
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('active')) {
            if ($request->active === '1') {
                $query->active();
            } else {
                $query->where('active', false);
            }
        }

        if ($request->filled('store_id')) {
            $query->where('store_id', $request->store_id);
        }

        $perPage = $request->get('per_page', 15); // Por defecto 15 por página
        $customers = $query->orderBy('first_name')->paginate($perPage);

        ActivityLog::createLog([
            'action_type' => 'other',
            'action_name' => 'Visualizar Clientes',
            'description' => 'Visualizó lista de clientes',
            'severity' => 'info',
        ]);

        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create()
    {
        $stores = Store::with('manager')->get();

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
        $request->validate([
            'first_name' => 'required|string|max:45',
            'last_name' => 'required|string|max:45',
            'email' => 'required|email|unique:customer,email',
            'store_id' => 'required|exists:store,store_id',
            'address_id' => 'required|integer',
        ]);

        $customer = Customer::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'store_id' => $request->store_id,
            'address_id' => $request->address_id,
            'active' => true,
            'create_date' => now(),
        ]);

        ActivityLog::createLog([
            'action_type' => 'other',
            'action_name' => 'Crear Cliente',
            'description' => "Creó nuevo cliente: {$customer->full_name}",
            'metadata' => ['customer_id' => $customer->customer_id],
            'severity' => 'info',
        ]);

        return redirect()->route('customers.index')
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
        $stores = Store::with('manager')->get();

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
            'first_name', 'last_name', 'email', 'store_id',
            'address_id', 'active'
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
}
