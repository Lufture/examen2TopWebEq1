<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ========================================
// RUTAS PÚBLICAS
// ========================================

Route::get('/', function () {
    return view('welcome');
});

// ========================================
// RUTAS DE AUTENTICACIÓN (Laravel UI)
// ========================================

Auth::routes(['verify' => true]);

// ========================================
// RUTAS DE VERIFICACIÓN DE EMAIL
// ========================================

Route::middleware('auth')->group(function () {
    // Mostrar página de verificación pendiente
    Route::get('/email/verify', [VerificationController::class, 'show'])
        ->name('verification.notice');

    // Verificar email con link firmado
    Route::get('/verify-email/{id}/{hash}', VerificationController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    // Reenviar correo de verificación
    Route::post('/email/verification-notification', [VerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

// ========================================
// RUTAS PROTEGIDAS (Auth + Verified)
// ========================================

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard principal
    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Perfil de usuario (accesible SIN verificación completada)
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [UserController::class, 'profile'])->name('profile');
        Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
        Route::put('/profile/password', [UserController::class, 'updatePassword'])->name('profile.password');
    });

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

// ========================================
// RUTA DE PRUEBA
// ========================================

Route::middleware(['auth'])->get('/test-log', function () {
    \App\Models\ActivityLog::createLog([
        'action_type' => 'other',
        'action_name' => 'Prueba de Log',
        'description' => 'Esto es una prueba del sistema de auditoría',
        'severity' => 'info',
    ]);

    return redirect()->back()->with('success', 'Log de prueba creado exitosamente');
});
Route::get('/test-email', function () {
    Mail::raw('Test email content', function ($message) {
        $message->to($_ENV['MAIL_TO_TEST'])
                ->subject('Test Email');
    });
    return 'Test email sent!';
});