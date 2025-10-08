<?php

namespace App\Helpers;

use App\Models\ActivityLog;

class ActivityLogHelper
{
    /**
     * Registrar una actividad de forma rápida
     */
    public static function log(
        string $actionType,
        string $actionName,
        string $description,
        $loggable = null,
        array $properties = [],
        string $severity = 'info'
    ) {
        $data = [
            'action_type' => $actionType,
            'action_name' => $actionName,
            'description' => $description,
            'properties' => $properties,
            'severity' => $severity,
        ];

        if ($loggable) {
            $data['loggable_type'] = get_class($loggable);
            $data['loggable_id'] = $loggable->getKey();
        }

        return ActivityLog::createLog($data);
    }

    /**
     * Log de renta creada
     */
    public static function logRentalCreated($rental)
    {
        return self::log(
            'rental_create',
            'Nueva Renta',
            "Creó una nueva renta para el cliente ID: {$rental->customer_id}",
            $rental,
            [
                'customer_id' => $rental->customer_id,
                'inventory_id' => $rental->inventory_id,
                'rental_date' => $rental->rental_date,
            ],
            'info'
        );
    }

    /**
     * Log de renta devuelta
     */
    public static function logRentalReturned($rental)
    {
        return self::log(
            'rental_return',
            'Devolución de Renta',
            "Registró la devolución de la renta ID: {$rental->rental_id}",
            $rental,
            [
                'rental_id' => $rental->rental_id,
                'return_date' => $rental->return_date,
            ],
            'info'
        );
    }

    /**
     * Log de pago creado
     */
    public static function logPaymentCreated($payment)
    {
        return self::log(
            'payment_create',
            'Nuevo Pago',
            "Registró un pago de \${$payment->amount} del cliente ID: {$payment->customer_id}",
            $payment,
            [
                'customer_id' => $payment->customer_id,
                'amount' => $payment->amount,
                'payment_date' => $payment->payment_date,
            ],
            'info'
        );
    }

    /**
     * Log de acceso denegado
     */
    public static function logAccessDenied($route, $requiredRole = null)
    {
        return self::log(
            'other',
            'Acceso Denegado',
            "Intento de acceso no autorizado a: {$route}",
            null,
            [
                'route' => $route,
                'required_role' => $requiredRole,
                'user_role' => auth()->user()?->role,
            ],
            'warning'
        );
    }

    /**
     * Log de error
     */
    public static function logError($message, $exception = null)
    {
        $properties = ['message' => $message];

        if ($exception) {
            $properties['exception'] = [
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ];
        }

        return self::log(
            'other',
            'Error del Sistema',
            $message,
            null,
            $properties,
            'error'
        );
    }

    /**
     * Obtener estadísticas de logs
     */
    public static function getStats($days = 30)
    {
        $logs = ActivityLog::recent($days);

        return [
            'total' => $logs->count(),
            'by_type' => $logs->selectRaw('action_type, COUNT(*) as count')
                ->groupBy('action_type')
                ->pluck('count', 'action_type'),
            'by_severity' => $logs->selectRaw('severity, COUNT(*) as count')
                ->groupBy('severity')
                ->pluck('count', 'severity'),
            'by_user' => $logs->selectRaw('user_id, COUNT(*) as count')
                ->groupBy('user_id')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->with('user:id,name')
                ->get(),
        ];
    }
}