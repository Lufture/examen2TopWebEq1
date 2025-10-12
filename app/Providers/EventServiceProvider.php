<?php

namespace App\Providers;

use App\Listeners\LogFailedLogin;
use App\Listeners\LogPasswordReset;
use App\Listeners\LogRegisteredUser;
use App\Listeners\LogSuccessfulLogin;
use App\Listeners\LogSuccessfulLogout;
use App\Listeners\LogEmailVerificationSent;
use App\Listeners\LogVerifiedEmail;
use App\Listeners\LogPasswordResetRequested;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        // ========================================
        // EVENTOS DE AUTENTICACIÓN
        // ========================================

        // Evento cuando un usuario se registra
        Registered::class => [
            LogRegisteredUser::class,
            LogEmailVerificationSent::class,
        ],

        // Evento cuando un usuario verifica su email
        Verified::class => [
            LogVerifiedEmail::class,
        ],

        // Evento de login exitoso
        Login::class => [
            LogSuccessfulLogin::class,
        ],

        // Evento de login fallido
        Failed::class => [
            LogFailedLogin::class,
        ],

        // Evento de logout
        Logout::class => [
            LogSuccessfulLogout::class,
        ],

        // Evento de reset de contraseña
        PasswordReset::class => [
            LogPasswordReset::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}