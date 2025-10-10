<?php
// app/Listeners/LogEmailVerificationSent.php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Registered;

class LogEmailVerificationSent
{
    public function handle(Registered $event): void
    {
        $user = $event->user;

        ActivityLog::create([
            'user_id' => $user->id,
            'action_type' => 'register',
            'action_name' => 'Correo de Verificación Enviado',
            'description' => "Se envió correo de verificación a: {$user->email}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'severity' => 'info',
        ]);
    }
}
?>