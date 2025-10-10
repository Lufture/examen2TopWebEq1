<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Store;
use App\Traits\Loggable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    use Loggable;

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

        $customers = $query->orderBy('first_name')->paginate(15);

        $this->logActivity('view', 'Visualizó lista de clientes');

        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create()
    {
        $stores = Store::all();
        
        $this->logActivity('view', 'Accedió al formulario de nuevo cliente');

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

        $this->logActivity(
            'create', 
            "Creó nuevo cliente: {$customer->full_name}",
            ['customer_id' => $customer->customer_id]
        );

        return redirect()->route('customers.index')
            ->with('success', 'Cliente creado exitosamente.');
    }

    /**
     * Display the specified customer.
     */
    public function show(Customer $customer)
    {
        $customer->load(['store']);

        $this->logActivity(
            'view', 
            "Visualizó detalles del cliente: {$customer->full_name}"
        );

        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function edit(Customer $customer)
    {
        $stores = Store::all();

        $this->logActivity(
            'view', 
            "Accedió al formulario de edición del cliente: {$customer->full_name}"
        );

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

        $this->logActivity(
            'update', 
            "Actualizó cliente: {$customer->full_name}",
            [
                'old_data' => $oldData,
                'new_data' => $customer->fresh()->toArray()
            ]
        );

        return redirect()->route('customers.index')
            ->with('success', 'Cliente actualizado exitosamente.');
    }

    /**
     * Remove the specified customer from storage.
     */
    public function destroy(Customer $customer)
    {
        $customerName = $customer->full_name;
        $customerId = $customer->customer_id;
        
        $customer->delete();

        $this->logActivity(
            'delete', 
            "Eliminó cliente: {$customerName}",
            ['deleted_customer_id' => $customerId],
            'warning'
        );

        return redirect()->route('customers.index')
            ->with('success', 'Cliente eliminado exitosamente.');
    }

    /**
     * Toggle customer active status.
     */
    public function toggleStatus(Customer $customer)
    {
        $oldStatus = $customer->active;
        $customer->update(['active' => !$customer->active]);

        $newStatus = $customer->active ? 'activado' : 'desactivado';
        
        $this->logActivity(
            'update', 
            "Cambió estado del cliente {$customer->full_name} a {$newStatus}",
            [
                'customer_id' => $customer->customer_id,
                'old_status' => $oldStatus,
                'new_status' => $customer->active
            ]
        );

        return redirect()->back()
            ->with('success', "Cliente {$newStatus} exitosamente.");
    }
}