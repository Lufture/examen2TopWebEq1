<?php
// app/Listeners/LogPasswordResetRequested.php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\PasswordReset;

class LogPasswordResetRequested
{
    public function handle(PasswordReset $event): void
    {
        $user = $event->user;

        ActivityLog::create([
            'user_id' => $user->id,
            'action_type' => 'password_reset',
            'action_name' => 'Contraseña Restablecida',
            'description' => "{$user->name} restableció exitosamente su contraseña",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'severity' => 'warning',
        ]);
    }
}