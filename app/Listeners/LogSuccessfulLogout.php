<?php

namespace App\Listeners;

use App\Models\ActivityLog;
use App\Models\UserSession;
use Illuminate\Auth\Events\Logout;

class LogSuccessfulLogout
{
    public function handle(Logout $event): void
    {
        $user = $event->user;

        if ($user) {
            // Marcar sesión como cerrada
            $session = UserSession::where('user_id', $user->id)
                ->where('session_id', session()->getId())
                ->whereNull('logout_at')
                ->first();

            if ($session) {
                $session->markAsLoggedOut();
            }

            // Registrar en activity log
            ActivityLog::create([
                'user_id' => $user->id,
                'action_type' => 'logout',
                'action_name' => 'Cierre de Sesión',
                'description' => "{$user->name} cerró sesión",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'url' => request()->fullUrl(),
                'method' => request()->method(),
                'severity' => 'info',
            ]);
        }
    }
}