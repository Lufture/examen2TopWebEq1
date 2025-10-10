<?php
// app/Listeners/LogVerifiedEmail.php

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
            'description' => "{$user->name} verificó exitosamente su email: {$user->email}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'severity' => 'info',
        ]);
    }
}
?>