<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioSesion;
use App\Http\Controllers\Registro;
use App\Http\Controllers\Items;

Route::get('/', function () {
    return view('welcome');
});


Route::get('index', function() {
    return view(index);
});

// Rutas de /api/
Route::prefix('api')->group(function () {
    // Rutas de la página de registro
    Route::controller(Registro::class)->group(function () {
        Route::get('registro', 'get');
        Route::post('registro', 'post');
    });

    // Rutas de la página de Inicio de Sesión
    Route::controller(InicioSesion::class)->group(function () {
        Route::get('login', 'get');
        Route::post('login', 'post');      
    });

    // Rutas de la página de Items
    Route::controller(Items::class)->group(function () {
        Route::get('items', 'get');
        Route::put('items/{id}', 'put');
        Route::delete('items/{id}', 'delete');
    });
});