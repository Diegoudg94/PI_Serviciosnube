<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;

Route::get('/', function () {
    // Para que la raíz redirija a /movies
    return redirect()->route('movies.index');
});

// Rutas REST para las películas
Route::resource('movies', MovieController::class);