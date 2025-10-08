<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Ver perfil del usuario autenticado
    public function profile()
    {
        $user = auth()->user()->load(['customer', 'staff', 'store']);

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
        $query = User::with(['customer', 'staff', 'store']);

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
        $user->load(['customer', 'staff', 'store', 'activityLogs', 'sessions']);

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

    // Eliminar usuario
    public function destroy(User $user)
    {
        $userName = $user->name;

        ActivityLog::createLog([
            'action_type' => 'user_delete',
            'action_name' => 'Eliminar Usuario',
            'description' => "Eliminó el usuario: {$userName}",
            'properties' => $user->toArray(),
            'severity' => 'critical',
        ]);

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Usuario eliminado exitosamente');
    }
}