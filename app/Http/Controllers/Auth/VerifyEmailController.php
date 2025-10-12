<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifyEmailController extends Controller
{
    /**
     * Mostrar aviso de verificación
     */
    public function show(Request $request)
    {
        return $request->user()->hasVerifiedEmail()
            ? redirect()->route('dashboard')
            : view('auth.verify-email');
    }

    /**
     * Verificar email con link firmado
     */
    public function verify(Request $request)
    {
        // Validar firma del URL
        if (!$request->hasValidSignature()) {
            abort(403, 'Link de verificación inválido o expirado.');
        }

        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard')->with('verified', true);
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return redirect()->route('dashboard')
            ->with('verified', true)
            ->with('status', '¡Email verificado exitosamente!');
    }

    /**
     * Reenviar email de verificación
     */
    public function resend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $request->user()->sendEmailVerificationNotification();

        // Registrar en logs
        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action_type' => 'register',
            'action_name' => 'Reenvío de Verificación',
            'description' => "{$request->user()->name} reenvió el correo de verificación",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'severity' => 'info',
        ]);

        return back()->with('resent', true)
            ->with('status', 'Correo de verificación enviado nuevamente.');
    }
}