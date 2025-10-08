<?php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\PasswordReset;

class LogPasswordReset
{
    public function handle(PasswordReset $event): void
    {
        $user = $event->user;

        // Registrar cambio de contraseña
        ActivityLog::create([
            'user_id' => $user->id,
            'action_type' => 'password_reset',
            'action_name' => 'Cambio de Contraseña',
            'description' => "{$user->name} cambió su contraseña",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
            'severity' => 'warning',
        ]);
    }
}
