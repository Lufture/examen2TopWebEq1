<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SakilaImportController;
use App\Http\Controllers\CatalogController;

Route::get('/ping', fn() => ['pong' => true]);

Route::prefix('sakila')->group(function () {
    Route::post('/importar', [SakilaImportController::class, 'importar']);
    Route::get('/buscar',    [SakilaImportController::class, 'buscar']);
    Route::get('/film/{id}', [SakilaImportController::class, 'show']);

//Rutas para el catálogo Sakila
Route::prefix('catalog')->group(function () {
    Route::get('/disponibles', [CatalogController::class, 'buscarDisponibles']);
    Route::get('/disponibles/inmediata', [CatalogController::class, 'buscarDisponiblesInmediata']);
    Route::get('/film/{id}/detalles', [CatalogController::class, 'detalles']);
});

    // Route::post('/inventory/add', [SakilaInventoryController::class, 'add'])
    //     ->name('inventory.add')
    //     ->middleware('throttle:30,1');
});
