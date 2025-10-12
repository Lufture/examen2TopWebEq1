<?php

namespace App\Http\Controllers;

use App\Models\Sakila\Store;
use App\Models\Sakila\Staff;
use App\Models\Address;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    /**
     * Helper method to log activities
     */
    private function logActivity(string $actionName, string $description, array $properties = [], string $severity = 'info')
    {
        ActivityLog::createLog([
            'action_type' => 'other',
            'action_name' => $actionName,
            'description' => $description,
            'properties' => $properties,
            'severity' => $severity,
        ]);
    }

    /**
     * Display a listing of the stores.
     */
    public function index(Request $request)
    {
        $query = Store::with(['manager', 'address']);

        // Filtros de búsqueda
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('manager', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        $stores = $query->orderBy('store_id')->paginate(15);

        $this->logActivity('view', 'Visualizó lista de tiendas');

        return view('admin.stores.index', compact('stores'));
    }

    /**
     * Show the form for creating a new store.
     */
    public function create()
    {
        $availableManagers = Staff::active()
            ->whereDoesntHave('managedStore')
            ->orderBy('first_name')
            ->get();
        
        $addresses = Address::with('city')->orderBy('address')->get();

        $this->logActivity('view', 'Accedió al formulario de nueva tienda');

        return view('admin.stores.create', compact('availableManagers', 'addresses'));
    }

    /**
     * Store a newly created store in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'manager_staff_id' => 'required|exists:staff,staff_id|unique:store,manager_staff_id',
            'address_id' => 'required|integer',
        ]);

        $store = Store::create($request->only(['manager_staff_id', 'address_id']));

        $manager = Staff::find($request->manager_staff_id);

        $this->logActivity(
            'create',
            "Creó nueva tienda con manager {$manager->full_name}",
            ['store_id' => $store->store_id]
        );

        return redirect()->route('stores.index')
            ->with('success', 'Tienda creada exitosamente.');
    }

    /**
     * Display the specified store.
     */
    public function show(Store $store)
    {
        $store->load(['manager', 'address', 'staff', 'customers']);

        $stats = [
            'total_staff' => $store->staff()->count(),
            'active_staff' => $store->staff()->active()->count(),
            'total_customers' => $store->customers()->count(),
            'active_customers' => $store->customers()->active()->count(),
        ];

        $this->logActivity(
            'view',
            "Visualizó detalles de tienda #{$store->store_id}"
        );

        return view('admin.stores.show', compact('store', 'stats'));
    }

    /**
     * Show the form for editing the specified store.
     */
    public function edit(Store $store)
    {
        $availableManagers = Staff::active()
            ->where(function($q) use ($store) {
                $q->whereDoesntHave('managedStore')
                  ->orWhere('staff_id', $store->manager_staff_id);
            })
            ->orderBy('first_name')
            ->get();

        $addresses = Address::with('city')->orderBy('address')->get();

        $this->logActivity(
            'view',
            "Accedió al formulario de edición de tienda #{$store->store_id}"
        );

        return view('admin.stores.edit', compact('store', 'availableManagers', 'addresses'));
    }

    /**
     * Update the specified store in storage.
     */
    public function update(Request $request, Store $store)
    {
        $request->validate([
            'manager_staff_id' => 'required|exists:staff,staff_id|unique:store,manager_staff_id,' . $store->store_id . ',store_id',
            'address_id' => 'required|integer',
        ]);

        $oldData = $store->toArray();
        
        $store->update($request->only(['manager_staff_id', 'address_id']));

        $manager = Staff::find($request->manager_staff_id);

        $this->logActivity(
            'update',
            "Actualizó tienda #{$store->store_id} - Manager: {$manager->full_name}",
            [
                'old_data' => $oldData,
                'new_data' => $store->fresh()->toArray()
            ]
        );

        return redirect()->route('stores.index')
            ->with('success', 'Tienda actualizada exitosamente.');
    }

    /**
     * Remove the specified store from storage.
     */
    public function destroy(Store $store)
    {
        // Verificar que no tenga empleados o clientes activos
        if ($store->staff()->active()->count() > 0) {
            return redirect()->route('stores.index')
                ->with('error', 'No se puede eliminar una tienda con empleados activos.');
        }

        if ($store->customers()->active()->count() > 0) {
            return redirect()->route('stores.index')
                ->with('error', 'No se puede eliminar una tienda con clientes activos.');
        }

        $storeId = $store->store_id;
        $managerName = $store->manager->full_name ?? 'N/A';
        
        $store->delete();

        $this->logActivity(
            'delete',
            "Eliminó tienda #{$storeId} - Manager: {$managerName}",
            ['deleted_store_id' => $storeId],
            'warning'
        );

        return redirect()->route('stores.index')
            ->with('success', 'Tienda eliminada exitosamente.');
    }
}