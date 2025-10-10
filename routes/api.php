<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SakilaImportController;

Route::get('/ping', fn() => ['pong' => true]);

Route::prefix('sakila')->group(function () {
    Route::post('/importar', [SakilaImportController::class, 'importar']);
    Route::get('/buscar',    [SakilaImportController::class, 'buscar']);
    Route::get('/film/{id}', [SakilaImportController::class, 'show']);

    // Route::post('/inventory/add', [SakilaInventoryController::class, 'add'])
    //     ->name('inventory.add')
    //     ->middleware('throttle:30,1');
});
