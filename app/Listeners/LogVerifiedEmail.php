<?php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Verified;

class LogVerifiedEmail
{
    public function handle(Verified $event): void
    {
        $user = $event->user;

        ActivityLog::create([
            'user_id' => $user->id,
            'action_type' => 'register',
            'action_name' => 'Email Verificado',
            'description' => "{$user->name} verificó su email exitosamente",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
            'severity' => 'info',
        ]);
    }
}