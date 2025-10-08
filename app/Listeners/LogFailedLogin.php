<?php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Failed;

class LogFailedLogin
{
    public function handle(Failed $event): void
    {
        // Registrar intento fallido de login
        ActivityLog::create([
            'user_id' => null,
            'action_type' => 'login',
            'action_name' => 'Intento de Login Fallido',
            'description' => "Intento fallido de inicio de sesión para: {$event->credentials['email']}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
            'severity' => 'warning',
            'properties' => [
                'email' => $event->credentials['email'] ?? 'No proporcionado',
            ],
        ]);
    }
}