<?php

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
            'action_name' => 'Email de Verificación Enviado',
            'description' => "Email de verificación enviado a: {$user->email}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
            'severity' => 'info',
        ]);
    }
}