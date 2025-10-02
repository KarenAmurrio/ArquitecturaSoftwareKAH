<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\InscripcionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth','role:admin'])->group(function () {
Route::resource('cursos', CursoController::class);
});
Route::middleware(['auth','role:user'])->group(function () {

Route::resource('inscripciones', InscripcionController::class);
});


require __DIR__.'/auth.php';
