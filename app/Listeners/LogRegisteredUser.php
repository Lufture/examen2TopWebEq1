<?php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Registered;

class LogRegisteredUser
{
    public function handle(Registered $event): void
    {
        $user = $event->user;

        // Registrar nuevo usuario
        ActivityLog::create([
            'user_id' => $user->id,
            'action_type' => 'register',
            'action_name' => 'Nuevo Registro',
            'description' => "Nuevo usuario registrado: {$user->name} ({$user->email})",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
            'severity' => 'info',
            'properties' => [
                'role' => $user->role,
                'email' => $user->email,
            ],
        ]);
    }
}