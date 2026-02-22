<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/**Nueva ruta */
Route::get('/bienvenida', function () {
    // Cuando alguien visite localhost:8000/bienvenida, Laravel ejecutará esta función y devolverá este texto.
    return view('bienvenida');
});
