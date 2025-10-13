<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Ver perfil del usuario autenticado
    public function profile()
    {
        $user = auth()->user()->load(['customer', 'staff', 'store.manager']);

        $recentActivity = ActivityLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('profile.show', compact('user', 'recentActivity'));
    }

    // Actualizar perfil
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->update($request->only('name', 'email'));

        ActivityLog::createLog([
            'action_type' => 'user_update',
            'action_name' => 'Actualizar Perfil',
            'description' => 'Actualizó su información de perfil',
            'severity' => 'info',
        ]);

        return redirect()->route('profile')->with('success', 'Perfil actualizado exitosamente');
    }

    // Actualizar contraseña
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual es incorrecta']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        ActivityLog::createLog([
            'action_type' => 'password_reset',
            'action_name' => 'Cambio de Contraseña',
            'description' => 'Cambió su contraseña desde el perfil',
            'severity' => 'warning',
        ]);

        return redirect()->route('profile')->with('success', 'Contraseña actualizada exitosamente');
    }

    // Listar usuarios (solo admin)
    public function index(Request $request)
    {
        $query = User::with(['customer', 'staff', 'store.manager']);

        // Filtros
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $users = $query->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    // Mostrar usuario
    public function show(User $user)
    {
        $user->load(['customer', 'staff', 'store.manager', 'activityLogs', 'sessions']);

        $stats = [
            'total_logs' => $user->activityLogs()->count(),
            'logs_today' => $user->activityLogs()->today()->count(),
            'total_sessions' => $user->sessions()->count(),
            'active_sessions' => $user->sessions()->active()->count(),
        ];

        $recentLogs = $user->activityLogs()
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('admin.users.show', compact('user', 'stats', 'recentLogs'));
    }

    // Formulario de creación
    public function create()
    {
        return view('admin.users.create');
    }

    // Crear usuario
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:cliente,empleado,administrador'],
            'customer_id' => ['nullable', 'exists:customer,customer_id'],
            'staff_id' => ['nullable', 'exists:staff,staff_id'],
            'store_id' => ['nullable', 'exists:store,store_id'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'customer_id' => $request->customer_id,
            'staff_id' => $request->staff_id,
            'store_id' => $request->store_id,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        ActivityLog::createLog([
            'action_type' => 'user_update',
            'action_name' => 'Crear Usuario',
            'description' => "Creó el usuario: {$user->name} ({$user->role})",
            'loggable_type' => User::class,
            'loggable_id' => $user->id,
            'severity' => 'info',
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario creado exitosamente');
    }

    // Formulario de edición
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // Actualizar usuario
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', 'in:cliente,empleado,administrador'],
            'customer_id' => ['nullable', 'exists:customer,customer_id'],
            'staff_id' => ['nullable', 'exists:staff,staff_id'],
            'store_id' => ['nullable', 'exists:store,store_id'],
        ]);

        $oldData = $user->toArray();

        $user->update($request->only([
            'name',
            'email',
            'role',
            'customer_id',
            'staff_id',
            'store_id',
        ]));

        ActivityLog::createLog([
            'action_type' => 'user_update',
            'action_name' => 'Actualizar Usuario',
            'description' => "Actualizó el usuario: {$user->name}",
            'loggable_type' => User::class,
            'loggable_id' => $user->id,
            'properties' => [
                'old' => $oldData,
                'new' => $user->toArray(),
            ],
            'severity' => 'info',
        ]);

        return redirect()->route('users.show', $user)->with('success', 'Usuario actualizado exitosamente');
    }

    // Alternar estado activo/inactivo
    public function toggleStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'activado' : 'desactivado';

        ActivityLog::createLog([
            'action_type' => 'user_update',
            'action_name' => 'Cambiar Estado Usuario',
            'description' => "Cambió el estado del usuario {$user->name} a: {$status}",
            'loggable_type' => User::class,
            'loggable_id' => $user->id,
            'severity' => 'warning',
        ]);

        return redirect()->back()->with('success', "Usuario {$status} exitosamente");
    }

    /**
     * Reset user password to default.
     */
    public function resetPassword(User $user)
    {
        $defaultPassword = 'password123';
        $user->update(['password' => Hash::make($defaultPassword)]);

        ActivityLog::createLog([
            'action_type' => 'user_update',
            'action_name' => 'Resetear Contraseña',
            'description' => "Reseteó la contraseña del usuario {$user->name}",
            'loggable_type' => User::class,
            'loggable_id' => $user->id,
            'severity' => 'warning',
        ]);

        return redirect()->back()->with('success', "Contraseña reseteada exitosamente. Nueva contraseña: {$defaultPassword}");
    }

    /**
     * Force logout user from all devices.
     */
    public function forceLogout(User $user)
    {
        // Invalidar todas las sesiones del usuario
        $user->userSessions()->delete();
        
        // También podríamos invalidar tokens de API si los hay
        $user->tokens()->delete();

        ActivityLog::createLog([
            'action_type' => 'other',
            'action_name' => 'Cerrar Sesiones Forzado',
            'description' => "Cerró todas las sesiones del usuario {$user->name}",
            'loggable_type' => User::class,
            'loggable_id' => $user->id,
            'severity' => 'warning',
        ]);

        return redirect()->back()->with('success', 'Todas las sesiones del usuario han sido cerradas');
    }

    // Eliminar usuario
    public function destroy(User $user)
    {
        try {
            // Verificar si es el usuario actual (no se puede auto-eliminar)
            if ($user->id === Auth::id()) {
                return redirect()->route('users.index')
                    ->with('error', 'No puedes eliminar tu propio usuario.');
            }

            // Verificar si es el único administrador
            if ($user->role === 'administrador') {
                $adminCount = User::where('role', 'administrador')->where('is_active', true)->count();
                if ($adminCount <= 1) {
                    return redirect()->route('users.index')
                        ->with('error', 'No se puede eliminar el único administrador del sistema.');
                }
            }

            $userName = $user->name;
            $userData = [
                'id' => $user->id,
                'name' => $userName,
                'email' => $user->email,
                'role' => $user->role
            ];

            // Limpiar referencias en tablas relacionadas antes de eliminar
            if ($user->customer_id) {
                // Actualizar customer para remover la referencia al usuario
                DB::table('customer')->where('customer_id', $user->customer_id)->update(['user_id' => null]);
            }

            if ($user->staff_id) {
                // Actualizar staff para remover la referencia al usuario
                DB::table('staff')->where('staff_id', $user->staff_id)->update(['user_id' => null]);
            }

            // Registrar la actividad antes de eliminar
            ActivityLog::createLog([
                'action_type' => 'user_delete',
                'action_name' => 'Eliminar Usuario',
                'description' => "Eliminó el usuario: {$userName} (ID: {$user->id}, Rol: {$user->role})",
                'properties' => $userData,
                'severity' => 'critical',
            ]);

            // Eliminar el usuario
            $user->delete();

            return redirect()->route('users.index')
                ->with('success', "Usuario {$userName} eliminado exitosamente.");

        } catch (\Exception $e) {
            return redirect()->route('users.index')
                ->with('error', 'Error al eliminar el usuario: ' . $e->getMessage());
        }
    }
}