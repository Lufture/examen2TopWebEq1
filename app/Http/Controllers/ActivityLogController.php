<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\UserSession;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    // Ver logs para empleados (solo de su tienda) y administradores (todos)
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = ActivityLog::with('user')->orderBy('created_at', 'desc');

        // Si es empleado, filtrar solo por su tienda
        if ($user->role === 'empleado') {
            $query->whereHas('user', function ($q) use ($user) {
                $q->where('store_id', $user->store_id);
            });
        }
        // Si es administrador, mostrar todos los logs (sin filtro)

        // Filtros
        if ($request->filled('action_type')) {
            $query->where('action_type', $request->action_type);
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(50);

        return view('activity-logs.index', compact('logs'));
    }

    // Ver todos los logs (solo administradores)
    public function adminIndex(Request $request)
    {
        $query = ActivityLog::with('user')->orderBy('created_at', 'desc');

        // Filtros
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('action_type')) {
            $query->where('action_type', $request->action_type);
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('action_name', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(50);

        $stats = [
            'total' => ActivityLog::count(),
            'today' => ActivityLog::today()->count(),
            'week' => ActivityLog::recent(7)->count(),
            'errors' => ActivityLog::where('severity', 'error')->count(),
            'warnings' => ActivityLog::where('severity', 'warning')->count(),
        ];

        return view('admin.activity-logs.index', compact('logs', 'stats'));
    }

    // Ver detalle de un log
    public function show(ActivityLog $log)
    {
        return view('admin.activity-logs.show', compact('log'));
    }

    // Eliminar log
    public function destroy(ActivityLog $log)
    {
        $log->delete();

        return redirect()->back()->with('success', 'Log eliminado exitosamente');
    }

    // Ver sesiones activas
    public function activeSessions()
    {
        $sessions = UserSession::with('user')
            ->active()
            ->orderBy('last_activity', 'desc')
            ->get();

        $recentSessions = UserSession::with('user')
            ->recent(7)
            ->whereNotNull('logout_at')
            ->orderBy('logout_at', 'desc')
            ->limit(20)
            ->get();

        return view('admin.sessions.index', compact('sessions', 'recentSessions'));
    }

    // Terminar una sesión
    public function terminateSession(UserSession $session)
    {
        $session->markAsLoggedOut();

        ActivityLog::createLog([
            'action_type' => 'other',
            'action_name' => 'Sesión Terminada',
            'description' => "El administrador terminó la sesión del usuario {$session->user->name}",
            'severity' => 'warning',
        ]);

        return redirect()->back()->with('success', 'Sesión terminada exitosamente');
    }

    // Página de reportes
    public function reports()
    {
        // Estadísticas generales
        $stats = [
            'total_users' => \App\Models\User::count(),
            'active_users' => \App\Models\User::active()->count(),
            'total_logs' => ActivityLog::count(),
            'logs_today' => ActivityLog::today()->count(),
            'active_sessions' => UserSession::active()->count(),
        ];

        // Logs por tipo de acción (últimos 30 días)
        $logsByType = ActivityLog::recent(30)
            ->selectRaw('action_type, COUNT(*) as count')
            ->groupBy('action_type')
            ->get();

        // Usuarios más activos (últimos 30 días)
        $topUsers = ActivityLog::with('user')
            ->recent(30)
            ->selectRaw('user_id, COUNT(*) as count')
            ->groupBy('user_id')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        // Actividad por día (últimos 7 días)
        $activityByDay = ActivityLog::recent(7)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.reports.index', compact('stats', 'logsByType', 'topUsers', 'activityByDay'));
    }

    // Exportar logs
    public function exportLogs(Request $request)
    {
        $logs = ActivityLog::with('user')
            ->when($request->filled('date_from'), function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->date_to);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'activity_logs_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');

            // Encabezados
            fputcsv($file, ['ID', 'Usuario', 'Acción', 'Descripción', 'IP', 'Severidad', 'Fecha']);

            // Datos
            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->id,
                    $log->user ? $log->user->name : 'N/A',
                    $log->action_name,
                    $log->description,
                    $log->ip_address,
                    $log->severity,
                    $log->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}