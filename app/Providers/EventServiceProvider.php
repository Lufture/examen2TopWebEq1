<?php

namespace App\Providers;

use App\Listeners\LogEmailVerificationSent;
use App\Listeners\LogFailedLogin;
use App\Listeners\LogPasswordReset;
use App\Listeners\LogRegisteredUser;
use App\Listeners\LogSuccessfulLogin;
use App\Listeners\LogSuccessfulLogout;
use App\Listeners\LogVerifiedEmail;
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
        // Usuario registrado
        Registered::class => [
            LogRegisteredUser::class,
            LogEmailVerificationSent::class,
        ],

        // Email verificado
        Verified::class => [
            LogVerifiedEmail::class,
        ],

        // Login exitoso
        Login::class => [
            LogSuccessfulLogin::class,
        ],

        // Login fallido
        Failed::class => [
            LogFailedLogin::class,
        ],

        // Logout
        Logout::class => [
            LogSuccessfulLogout::class,
        ],

        // Contraseña restablecida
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