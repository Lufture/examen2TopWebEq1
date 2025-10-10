<?php

namespace App\Providers;

use App\Listeners\LogFailedLogin;
use App\Listeners\LogPasswordReset;
use App\Listeners\LogRegisteredUser;
use App\Listeners\LogSuccessfulLogin;
use App\Listeners\LogSuccessfulLogout;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        // Evento de registro
        Registered::class => [
            LogRegisteredUser::class,
            \App\Listeners\LogEmailVerificationSent::class,
        ],

        // Evento de verificación de email
        \Illuminate\Auth\Events\Verified::class => [
            \App\Listeners\LogVerifiedEmail::class,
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
            \App\Listeners\LogPasswordResetRequested::class,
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