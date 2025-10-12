<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Mail;

use App\Http\Controllers\CatalogUIController;
use App\Http\Controllers\AdminCatalogController;

// ========================================
// RUTAS PÚBLICAS
// ========================================
Route::get('/', function () {
    return view('welcome');
});

// ========================================
// RUTAS DE AUTENTICACIÓN (Laravel UI)
// ========================================

// Deshabilitar verificación automática de Laravel UI
Auth::routes(['verify' => false]);

// ========================================
// RUTAS DE VERIFICACIÓN DE EMAIL (Personalizadas)
// ========================================

Route::middleware('auth')->group(function () {
    // Mostrar página de verificación pendiente
    Route::get('/email/verify', [VerifyEmailController::class, 'show'])
        ->name('verification.notice');

    // Verificar email con link firmado
    Route::get('/email/verify/{id}/{hash}', [VerifyEmailController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    // Reenviar correo de verificación
    Route::post('/email/verification-notification', [VerifyEmailController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

// ========================================
// PERFIL (Accesible sin verificación)
// ========================================

Route::middleware('auth')->group(function () {
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [UserController::class, 'updatePassword'])->name('profile.password');
});

// ========================================
// RUTAS PROTEGIDAS (Auth + Verified)
// ========================================

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard principal (UNIFICADO)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Compatibilidad con Laravel UI
    Route::get('/home', function() {
        return redirect()->route('dashboard');
    })->name('home');

    // === RUTAS PARA CLIENTES ===
    Route::middleware(['role:cliente'])->group(function () {
        Route::get('/mis-rentas', [RentalController::class, 'myRentals'])->name('rentals.my');
        Route::get('/catalogo', [RentalController::class, 'catalog'])->name('catalog');
    });

    // === RUTAS PARA EMPLEADOS ===
    Route::middleware(['role:empleado'])->group(function () {
        // Gestión de rentas
        Route::resource('rentals', RentalController::class);
        Route::patch('/rentals/{rental}/return', [RentalController::class, 'markAsReturned'])->name('rentals.return');
        
        // Funcionalidades adicionales de rentas
        Route::get('/rentals/validate-customer', [RentalController::class, 'validateCustomer'])->name('rentals.validate-customer');
        Route::get('/rentals/show-inventory', [RentalController::class, 'showInventory'])->name('rentals.show-inventory');
        Route::post('/rentals/bulk-return', [RentalController::class, 'bulkReturn'])->name('rentals.bulk-return');
        Route::post('/rentals/report', [RentalController::class, 'generateReport'])->name('rentals.report');

        // Gestión de clientes
        Route::resource('customers', CustomerController::class);
        Route::patch('/customers/{customer}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('customers.toggle-status');
        Route::get('/customers/{customer}/confirm-delete', [CustomerController::class, 'confirmDelete'])->name('customers.confirm-delete');
        Route::delete('/customers/{customer}/force-destroy', [CustomerController::class, 'forceDestroy'])->name('customers.force-destroy');
        Route::prefix('staff/customers')->name('customers.')->group(function () {
            // Listado + filtros
            Route::get('/', [CustomerController::class, 'index'])->name('index');

            // formularios de UI
            Route::get('/crear', fn() => view('customers.create', [
                'stores' => \App\Models\Sakila\Store::with('address')->orderBy('store_id')->get()
            ]))->name('create');

            Route::get('/{customer}/editar', function (\App\Models\Sakila\Customer $customer) {
                return view('customers.edit', [
                    'customer' => $customer->load(['store', 'address']),
                    'stores'   => \App\Models\Sakila\Store::with('address')->orderBy('store_id')->get(),
                ]);
            })->name('edit');

            // Altas y edición
            Route::post('/',           [CustomerController::class, 'store'])->name('store');
            Route::put('/{customer}',  [CustomerController::class, 'update'])->name('update');

            // Historial por sucursal
            Route::get('/history',   [CustomerController::class, 'rentalHistory'])->name('history');

            // Validación de duplicados (AJAX)
            Route::get('/validate',     [CustomerController::class, 'validateDuplicate'])->name('validate');
        });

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
        Route::get('/admin/sessions', [ActivityLogController::class, 'activeSessions'])->name('admin.sessions');
        Route::delete('/admin/sessions/{session}', [ActivityLogController::class, 'terminateSession'])->name('admin.sessions.terminate');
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

// ========================================
// RUTAS DE PRUEBA (Solo desarrollo)
// ========================================


if (app()->environment('local')) {
    Route::get('/test-email', function () {
        Mail::raw('Test email content', function ($message) {
            $message->to(env('MAIL_TO_TEST'))
                ->subject('Test Email');
        });
        return 'Test email sent!';
    });

    Route::middleware(['auth'])->get('/test-log', function () {
        \App\Models\ActivityLog::create([
            'user_id' => auth()->id(),
            'action_type' => 'other',
            'action_name' => 'Prueba de Log',
            'description' => 'Esto es una prueba del sistema de auditoría',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'severity' => 'info',
        ]);

        return redirect()->back()->with('success', 'Log de prueba creado exitosamente');
    });

    Route::get('/catalog', [CatalogUIController::class, 'index'])->name('catalog.index');
    Route::get('/catalog/film/{id}', [CatalogUIController::class, 'show'])->name('catalog.show');
}
