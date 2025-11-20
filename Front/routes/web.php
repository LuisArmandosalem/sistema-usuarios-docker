<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('usuarios.index');
});

// Rutas para el CRUD de usuarios
Route::resource('usuarios', UsuarioController::class);
Route::get('usuarios/search', [UsuarioController::class, 'search'])->name('usuarios.search');