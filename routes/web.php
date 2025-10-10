<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\SakilaImportController;

Route::prefix('catalogo')->group(function () {
    Route::post('/importar', [CatalogoController::class, 'importar']); // titulo=...
    Route::get('/buscar',    [CatalogoController::class, 'buscar']);
    Route::get('/{pelicula}',[CatalogoController::class, 'show']);
});

Route::prefix('sakila')->name('sakila.')->group(function () {
    // Consumo de OMDb y registro automatizado en tablas de Sakila
    Route::post('/importar', [SakilaImportController::class, 'importar'])
        ->name('importar')           // sakila.importar
        ->middleware('throttle:30,1');// evita abusos

    // Route::post('/inventory/add', [SakilaInventoryController::class, 'add'])
    //     ->name('inventory.add')
    //     ->middleware('throttle:30,1');
});