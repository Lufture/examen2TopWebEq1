<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogUIController;
use App\Http\Controllers\AdminCatalogController;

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
        // Route::get('/mis-rentas', [RentalController::class, 'myRentals'])->name('rentals.my');
        // Route::get('/catalogo', [RentalController::class, 'catalog'])->name('catalog');
    });

    // === RUTAS PARA EMPLEADOS ===
    Route::middleware(['role:empleado,administrador'])->group(function () {
        // Gestión de rentas
        // Route::resource('rentals', RentalController::class);

        // Gestión de clientes
        // Route::resource('customers', CustomerController::class);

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

        // Gestión del catálogo Sakila
        Route::prefix('admin/catalog')->name('admin.catalog.')->group(function () {
            // Películas
            Route::get('/',                [AdminCatalogController::class, 'index'])->name('index');
            Route::get('/create',          [AdminCatalogController::class, 'create'])->name('create');
            Route::post('/store',          [AdminCatalogController::class, 'store'])->name('store');
            Route::get('/{film}/edit',     [AdminCatalogController::class, 'edit'])->name('edit');
            Route::put('/{film}',          [AdminCatalogController::class, 'update'])->name('update');

            // Importar desde OMDb
            Route::post('/omdb/import',    [AdminCatalogController::class, 'importFromOmdb'])->name('omdb.import');

            // Inventario global por tienda
            Route::get('/{film}/inventory',  [AdminCatalogController::class, 'inventory'])->name('inventory');
            Route::put('/{film}/inventory',  [AdminCatalogController::class, 'inventoryUpdate'])->name('inventory.update');

            // Catálogos auxiliares
            Route::get('/categories',      [AdminCatalogController::class, 'categories'])->name('categories');
            Route::post('/categories',     [AdminCatalogController::class, 'categoryStore'])->name('categories.store');

            Route::get('/languages',       [AdminCatalogController::class, 'languages'])->name('languages');
            Route::post('/languages',      [AdminCatalogController::class, 'languageStore'])->name('languages.store');
        });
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

Route::get('/catalog', [CatalogUIController::class, 'index'])->name('catalog.index');
Route::get('/catalog/film/{id}', [CatalogUIController::class, 'show'])->name('catalog.show');