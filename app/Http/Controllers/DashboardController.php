<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;


use App\Models\Sakila\Customer;
use App\Models\Sakila\Rental;
use App\Models\User;
use App\Models\UserSession;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Mostrar dashboard según el rol del usuario
     */
    public function index()
    {
        $user = auth()->user();

        // Verificar que el usuario esté activo
        if (!$user->is_active) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'Tu cuenta ha sido desactivada.');
        }

        // Redirigir según el rol
        return match($user->role) {
            'administrador' => $this->adminDashboard(),
            'empleado' => $this->employeeDashboard(),
            'cliente' => $this->customerDashboard(),
            default => $this->defaultDashboard(),
        };
    }

    /**
     * Dashboard para administradores
     */
    protected function adminDashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::active()->count(),
            'total_customers' => $this->safeCount(Customer::class),
            'active_sessions' => UserSession::active()->count(),
            'logs_today' => ActivityLog::today()->count(),
            'logs_week' => ActivityLog::recent(7)->count(),
        ];

        $recentLogs = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $activeSessions = UserSession::with('user')
            ->active()
            ->orderBy('last_activity', 'desc')
            ->limit(5)
            ->get();

        return view('dashboards.admin', compact('stats', 'recentLogs', 'activeSessions'));
    }

    /**
     * Dashboard para empleados
     */
    protected function employeeDashboard()
    {
        $user = auth()->user();

        $stats = [
            'my_store_id' => $user->store_id,
            'my_actions_today' => ActivityLog::where('user_id', $user->id)
                ->today()
                ->count(),
            'store_active_sessions' => $this->getStoreActiveSessions($user->store_id),
        ];

        $recentActivity = ActivityLog::with('user')
            ->whereHas('user', function ($q) use ($user) {
                $q->where('store_id', $user->store_id);
            })
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboards.employee', compact('stats', 'recentActivity'));
    }

    /**
     * Dashboard para clientes
     */
    protected function customerDashboard()
    {
        $user = auth()->user();

        $stats = [
            'customer_id' => $user->customer_id,
            'total_activity' => ActivityLog::where('user_id', $user->id)->count(),
        ];

        $myActivity = ActivityLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboards.customer', compact('stats', 'myActivity'));
    }

    /**
     * Dashboard por defecto (fallback)
     */
    protected function defaultDashboard()
    {
        return view('dashboard', [
            'user' => auth()->user(),
            'message' => 'Bienvenido a Sakila Rentals'
        ]);
    }

    /**
     * Método auxiliar para contar registros de forma segura
     */
    protected function safeCount(string $model): int
    {
        try {
            return $model::count();
        } catch (\Exception $e) {
            \Log::warning("No se pudo contar registros de {$model}: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Obtener sesiones activas de una tienda
     */
    protected function getStoreActiveSessions(?int $storeId): int
    {
        if (!$storeId) {
            return 0;
        }

        return UserSession::whereHas('user', function ($q) use ($storeId) {
            $q->where('store_id', $storeId);
        })
        ->active()
        ->count();
    }
}