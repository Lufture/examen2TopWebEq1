<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogoController;

Route::prefix('catalogo')->group(function () {
    Route::post('/importar', [CatalogoController::class, 'importar']); // titulo=...
    Route::get('/buscar',    [CatalogoController::class, 'buscar']);
    Route::get('/{pelicula}',[CatalogoController::class, 'show']);
});
