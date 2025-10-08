<?php

namespace App\Listeners;

use App\Models\ActivityLog;
use App\Models\UserSession;
use Illuminate\Auth\Events\Login;

class LogSuccessfulLogin
{
    public function handle(Login $event): void
    {
        $user = $event->user;

        // Actualizar último login
        $user->updateLastLogin();

        // Crear sesión
        UserSession::createSession($user->id);

        // Registrar en activity log
        ActivityLog::createLog([
            'action_type' => 'login',
            'action_name' => 'Inicio de Sesión',
            'description' => "{$user->name} ({$user->role}) inició sesión exitosamente",
            'severity' => 'info',
            'properties' => [
                'role' => $user->role,
                'remember' => $event->remember,
            ],
        ]);
    }
}