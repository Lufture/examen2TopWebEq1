<?php

namespace App\Http\Controllers;

use App\Models\Sakila\Staff;
use App\Models\Sakila\Store;
use App\Models\User;
use App\Models\Address;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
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
     * Display a listing of the staff.
     */
    public function index(Request $request)
    {
        $query = Staff::with(['store', 'user']);

        // Filtros
        if ($request->filled('store_id')) {
            $query->where('store_id', $request->store_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'inactive') {
                $query->where('active', false);
            }
        }

        $staff = $query->orderBy('first_name')->paginate(15);
        $stores = Store::with('manager')->get();

        $this->logActivity('view', 'Visualizó lista de empleados');

        return view('admin.staff.index', compact('staff', 'stores'));
    }

    /**
     * Show the form for creating a new staff member.
     */
    public function create()
    {
        $stores = Store::with('manager')->get();
        $addresses = Address::with('city')->orderBy('address')->get();

        $this->logActivity('view', 'Accedió al formulario de nuevo empleado');

        return view('admin.staff.create', compact('stores', 'addresses'));
    }

    /**
     * Store a newly created staff member in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:45',
            'last_name' => 'required|string|max:45',
            'email' => 'required|email|max:50|unique:staff,email',
            'username' => 'required|string|max:16|unique:staff,username',
            'password' => 'required_if:create_user_account,1|string|min:6|confirmed',
            'store_id' => 'required|exists:store,store_id',
            'address_id' => 'required|integer',
            'active' => 'boolean',
            'create_user_account' => 'boolean',
            'user_role' => 'required_if:create_user_account,1|in:empleado,administrador',
        ]);

        // Crear empleado (sin contraseña en staff)
        $staff = Staff::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => null, // No almacenar contraseña en staff
            'store_id' => $request->store_id,
            'address_id' => $request->address_id,
            'active' => $request->boolean('active', true),
        ]);

        // Crear cuenta de usuario si se solicita
        if ($request->boolean('create_user_account')) {
            $user = User::create([
                'name' => $staff->full_name,
                'email' => $staff->email,
                'password' => Hash::make($request->password),
                'role' => $request->user_role,
                'staff_id' => $staff->staff_id,
                'store_id' => $staff->store_id,
                'active' => true,
            ]);

            $staff->update(['user_id' => $user->id]);
        }

        $this->logActivity(
            'create',
            "Creó nuevo empleado {$staff->full_name}",
            ['staff_id' => $staff->staff_id, 'user_created' => $request->boolean('create_user_account')]
        );

        return redirect()->route('staff.index')
            ->with('success', 'Empleado creado exitosamente.');
    }

    /**
     * Display the specified staff member.
     */
    public function show(Staff $staff)
    {
        $staff->load(['store', 'user', 'address']);

        $stats = [
            'is_manager' => $staff->isManager(),
            'has_user_account' => $staff->hasUser(),
            'total_rentals' => $staff->rentals()->count(),
            'active_rentals' => $staff->rentals()->active()->count(),
        ];

        $this->logActivity(
            'view',
            "Visualizó detalles del empleado {$staff->full_name}"
        );

        return view('admin.staff.show', compact('staff', 'stats'));
    }

    /**
     * Show the form for editing the specified staff member.
     */
    public function edit(Staff $staff)
    {
        $stores = Store::with('manager')->get();
        $addresses = Address::with('city')->orderBy('address')->get();

        $this->logActivity(
            'view',
            "Accedió al formulario de edición del empleado {$staff->full_name}"
        );

        return view('admin.staff.edit', compact('staff', 'stores', 'addresses'));
    }

    /**
     * Update the specified staff member in storage.
     */
    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'first_name' => 'required|string|max:45',
            'last_name' => 'required|string|max:45',
            'email' => 'required|email|max:50|unique:staff,email,' . $staff->staff_id . ',staff_id',
            'username' => 'required|string|max:16|unique:staff,username,' . $staff->staff_id . ',staff_id',
            'store_id' => 'required|exists:store,store_id',
            'address_id' => 'required|integer',
            'active' => 'boolean',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $oldData = $staff->toArray();
        
        $updateData = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'username' => $request->username,
            'store_id' => $request->store_id,
            'address_id' => $request->address_id,
            'active' => $request->boolean('active', true),
        ];

        // Actualizar contraseña si se proporciona
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $staff->update($updateData);

        // Actualizar usuario asociado si existe
        if ($staff->user) {
            $userUpdateData = [
                'name' => $staff->full_name,
                'email' => $staff->email,
                'active' => $staff->active,
                'store_id' => $staff->store_id,
            ];

            if ($request->filled('password')) {
                $userUpdateData['password'] = Hash::make($request->password);
            }

            $staff->user->update($userUpdateData);
        }

        $this->logActivity(
            'update',
            "Actualizó empleado {$staff->full_name}",
            [
                'old_data' => $oldData,
                'new_data' => $staff->fresh()->toArray()
            ]
        );

        return redirect()->route('staff.index')
            ->with('success', 'Empleado actualizado exitosamente.');
    }

    /**
     * Remove the specified staff member from storage.
     */
    public function destroy(Staff $staff)
    {
        // Verificar que no sea manager de una tienda
        if ($staff->isManager()) {
            return redirect()->route('staff.index')
                ->with('error', 'No se puede eliminar un empleado que es manager de una tienda.');
        }

        // Verificar que no tenga rentas activas
        if ($staff->rentals()->active()->count() > 0) {
            return redirect()->route('staff.index')
                ->with('error', 'No se puede eliminar un empleado con rentas activas.');
        }

        $staffName = $staff->full_name;
        $staffId = $staff->staff_id;

        // Eliminar usuario asociado si existe
        if ($staff->user) {
            $staff->user->delete();
        }

        $staff->delete();

        $this->logActivity(
            'delete',
            "Eliminó empleado {$staffName}",
            ['deleted_staff_id' => $staffId],
            'warning'
        );

        return redirect()->route('staff.index')
            ->with('success', 'Empleado eliminado exitosamente.');
    }

    /**
     * Toggle staff active status.
     */
    public function toggleStatus(Staff $staff)
    {
        $newStatus = !$staff->active;
        $staff->update(['active' => $newStatus]);

        // Actualizar usuario asociado si existe
        if ($staff->user) {
            $staff->user->update(['active' => $newStatus]);
        }

        $status = $newStatus ? 'activó' : 'desactivó';

        $this->logActivity(
            'update',
            "Se {$status} empleado {$staff->full_name}",
            ['new_status' => $newStatus ? 'active' : 'inactive']
        );

        return redirect()->route('staff.index')
            ->with('success', "Empleado {$status} exitosamente.");
    }

    /**
     * Create user account for staff member.
     */
    public function createUserAccount(Request $request, Staff $staff)
    {
        $request->validate([
            'user_role' => 'required|in:empleado,administrador',
        ]);

        if ($staff->user) {
            return redirect()->route('staff.show', $staff)
                ->with('error', 'Este empleado ya tiene una cuenta de usuario.');
        }

        $user = User::create([
            'name' => $staff->full_name,
            'email' => $staff->email,
            'password' => Hash::make('password123'), // Contraseña temporal
            'role' => $request->user_role,
            'staff_id' => $staff->staff_id,
            'store_id' => $staff->store_id,
            'active' => true,
        ]);

        $staff->update(['user_id' => $user->id]);

        $this->logActivity(
            'create',
            "Creó cuenta de usuario para empleado {$staff->full_name}",
            ['user_id' => $user->id, 'role' => $request->user_role]
        );

        return redirect()->route('staff.show', $staff)
            ->with('success', 'Cuenta de usuario creada exitosamente. Contraseña temporal: password123');
    }
}