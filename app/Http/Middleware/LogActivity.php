<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use App\Models\UserSession;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        // Actualizar actividad de la sesión si existe usuario autenticado
        if (auth()->check()) {
            $this->updateSessionActivity();
        }

        $response = $next($request);

        // Registrar actividades específicas después de la respuesta
        if (auth()->check()) {
            $this->logSpecificActivities($request, $response);
        }

        return $response;
    }

    protected function updateSessionActivity()
    {
        $session = UserSession::where('user_id', auth()->id())
            ->where('session_id', session()->getId())
            ->whereNull('logout_at')
            ->first();

        if ($session) {
            $session->updateActivity();
        }
    }

    protected function logSpecificActivities(Request $request, Response $response)
    {
        // Solo registrar métodos que modifican datos o son críticos
        $method = $request->method();
        $path = $request->path();

        // Definir rutas a monitorear
        $monitoredRoutes = [
            'rental' => 'rental',
            'payment' => 'payment',
            'customer' => 'customer',
            'inventory' => 'inventory',
            'profile' => 'user',
        ];

        foreach ($monitoredRoutes as $keyword => $actionName) {
            if (str_contains($path, $keyword)) {
                $this->createActivityLog($request, $response, $actionName, $method);
                break;
            }
        }
    }

    protected function createActivityLog(Request $request, Response $response, $actionName, $method)
    {
        // Solo registrar si la respuesta es exitosa
        if ($response->getStatusCode() < 400) {
            $actionType = $this->determineActionType($method, $actionName);

            ActivityLog::createLog([
                'action_type' => $actionType,
                'action_name' => $this->formatActionName($method, $actionName),
                'description' => $this->generateDescription($method, $actionName, $request),
                'properties' => $this->getRelevantData($request),
                'severity' => $this->determineSeverity($method),
            ]);
        }
    }

    protected function determineActionType($method, $actionName)
    {
        $typeMap = [
            'rental' => 'rental_create',
            'payment' => 'payment_create',
            'customer' => 'user_update',
            'inventory' => 'inventory_update',
            'user' => 'user_update',
        ];

        return $typeMap[$actionName] ?? 'other';
    }

    protected function formatActionName($method, $actionName)
    {
        return strtoupper($method) . ' ' . ucfirst($actionName);
    }

    protected function generateDescription($method, $actionName, $request)
    {
        $user = auth()->user();
        $action = match($method) {
            'POST' => 'creó',
            'PUT', 'PATCH' => 'actualizó',
            'DELETE' => 'eliminó',
            default => 'accedió a',
        };

        return "{$user->name} {$action} {$actionName}";
    }

    protected function getRelevantData($request)
    {
        $data = [];

        // Capturar parámetros de ruta
        if ($request->route()) {
            $data['route_params'] = $request->route()->parameters();
        }

        // Capturar datos del formulario (excluyendo contraseñas)
        $input = $request->except(['password', 'password_confirmation', '_token']);
        if (!empty($input)) {
            $data['input'] = $input;
        }

        return $data;
    }

    protected function determineSeverity($method)
    {
        return match($method) {
            'DELETE' => 'warning',
            'POST', 'PUT', 'PATCH' => 'info',
            default => 'info',
        };
    }
}
