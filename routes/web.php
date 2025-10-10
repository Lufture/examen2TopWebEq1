<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::get('/', function () {
    return view('welcome');
});

// Rutas de autenticación (Laravel UI)
Auth::routes(['verify' => true]);

// Rutas protegidas (requieren autenticación)
Route::middleware(['auth'])->group(function () {

    // Verificación de email
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::post('/email/verification-notification', function (\Illuminate\Http\Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('resent', true);
    })->middleware('throttle:6,1')->name('verification.send');
});

Route::middleware(['auth', 'signed', 'throttle:6,1'])->group(function () {
    Route::get('/verify-email/{id}/{hash}', function (\Illuminate\Http\Request $request) {
        if (! hash_equals((string) $request->route('hash'), hash('sha256', $request->user()->getEmailForVerification()))) {
            abort(403);
        }

        if ($request->user()->hasVerifiedEmail()) {
            return redirect('/home')->with('verified', true);
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new \Illuminate\Auth\Events\Verified($request->user()));
        }

        return redirect('/home')->with('verified', true);
    })->name('verification.verify');
});

// Rutas protegidas (requieren autenticación Y verificación)
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard principal
    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Perfil de usuario (accesible sin verificar, pero registramos)
    Route::get('/profile', [UserController::class, 'profile'])->name('profile')->withoutMiddleware('verified');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update')->withoutMiddleware('verified');
    Route::put('/profile/password', [UserController::class, 'updatePassword'])->name('profile.password')->withoutMiddleware('verified');

    // === RUTAS PARA CLIENTES ===
    Route::middleware(['role:cliente'])->group(function () {
        Route::get('/mis-rentas', [RentalController::class, 'myRentals'])->name('rentals.my');
        Route::get('/catalogo', [RentalController::class, 'catalog'])->name('catalog');
    });

    // === RUTAS PARA EMPLEADOS ===
    Route::middleware(['role:empleado,administrador'])->group(function () {
        // Gestión de rentas
        Route::resource('rentals', RentalController::class);

        // Gestión de clientes
        Route::resource('customers', CustomerController::class);

        // Ver logs de actividad (solo su tienda)
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    });

    // === RUTAS SOLO PARA ADMINISTRADORES ===
    Route::middleware(['role:administrador'])->group(function () {
        // Gestión de usuarios
        Route::resource('users', UserController::class);
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

        // Logs de actividad completos
        Route::get('/admin/activity-logs', [ActivityLogController::class, 'adminIndex'])->name('admin.activity-logs');
        Route::get('/admin/activity-logs/{log}', [ActivityLogController::class, 'show'])->name('admin.activity-logs.show');
        Route::delete('/admin/activity-logs/{log}', [ActivityLogController::class, 'destroy'])->name('admin.activity-logs.destroy');

        // Sesiones activas
        Route::get('/admin/sessions', [ActivityLogController::class, 'activeSessions'])->name('admin.sessions');
        Route::delete('/admin/sessions/{session}', [ActivityLogController::class, 'terminateSession'])->name('admin.sessions.terminate');

        // Reportes
        Route::get('/admin/reports', [ActivityLogController::class, 'reports'])->name('admin.reports');
        Route::get('/admin/reports/export', [ActivityLogController::class, 'exportLogs'])->name('admin.reports.export');
    });
});

// Ruta de prueba para verificar auditoría
Route::middleware(['auth'])->get('/test-log', function () {
    \App\Models\ActivityLog::createLog([
        'action_type' => 'other',
        'action_name' => 'Prueba de Log',
        'description' => 'Esto es una prueba del sistema de auditoría',
        'severity' => 'info',
    ]);

    return redirect()->back()->with('success', 'Log de prueba creado exitosamente');
});