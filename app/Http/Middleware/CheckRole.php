<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Verificar si el usuario está autenticado
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Debes iniciar sesión para acceder a esta página');
        }

        $user = auth()->user();

        // Verificar si el usuario está activo
        if (!$user->is_active) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'Tu cuenta ha sido desactivada. Contacta al administrador.');
        }

        // Verificar si el usuario tiene alguno de los roles permitidos
        if (!$user->hasAnyRole($roles)) {
            // Registrar intento de acceso no autorizado
            ActivityLog::createLog([
                'action_type' => 'other',
                'action_name' => 'Acceso Denegado',
                'description' => "Intento de acceso no autorizado a: {$request->path()}",
                'severity' => 'warning',
                'properties' => [
                    'required_roles' => $roles,
                    'user_role' => $user->role,
                ],
            ]);

            abort(403, 'No tienes permiso para acceder a esta página');
        }

        return $next($request);
    }
}
