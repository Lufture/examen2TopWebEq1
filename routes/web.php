<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\SakilaImportController;


// Rutas públicas
Route::get('/', function () {
    return view('welcome');
});

// Rutas de autenticación (Laravel UI)
Auth::routes();

// Rutas protegidas (requieren autenticación)
Route::middleware(['auth'])->group(function () {

    // Dashboard principal
    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Perfil de usuario
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [UserController::class, 'updatePassword'])->name('profile.password');

    // === RUTAS PARA CLIENTES ===
    Route::middleware(['role:cliente'])->group(function () {
        Route::get('/mis-rentas', [RentalController::class, 'myRentals'])->name('rentals.my');
        Route::get('/catalogo', [RentalController::class, 'catalog'])->name('catalog');
    });

    // === RUTAS PARA EMPLEADOS ===
    Route::middleware(['role:empleado,administrador'])->group(function () {
        // Gestión de rentas
        Route::resource('rentals', RentalController::class);
        Route::patch('/rentals/{rental}/return', [RentalController::class, 'markAsReturned'])->name('rentals.return');

        // Gestión de clientes
        Route::resource('customers', CustomerController::class);
        Route::patch('/customers/{customer}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('customers.toggle-status');
        Route::get('/customers/{customer}/confirm-delete', [CustomerController::class, 'confirmDelete'])->name('customers.confirm-delete');
        Route::delete('/customers/{customer}/force-destroy', [CustomerController::class, 'forceDestroy'])->name('customers.force-destroy');

        // Ver logs de actividad (solo su tienda)
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    });

    // === RUTAS SOLO PARA ADMINISTRADORES ===
    Route::middleware(['role:administrador'])->group(function () {
        // Gestión de tiendas
        Route::resource('stores', StoreController::class);
        
        // Gestión de usuarios
        Route::resource('users', UserController::class);
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
        Route::post('/users/{user}/force-logout', [UserController::class, 'forceLogout'])->name('users.force-logout');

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