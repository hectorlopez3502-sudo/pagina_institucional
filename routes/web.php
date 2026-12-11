<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InstitucionController;

// Pagina principal (aqui se carga React)
Route::get('/', [InstitucionController::class, 'index']);

// Pagina de la oferta academica (se abre en otra pestaña)
Route::get('/oferta', [InstitucionController::class, 'index']);

// Rutas que entregan la informacion en formato JSON
Route::get('/api/inicio', [InstitucionController::class, 'inicio']);
Route::get('/api/institucional', [InstitucionController::class, 'institucional']);
Route::get('/api/carreras', [InstitucionController::class, 'carreras']);
Route::get('/api/galeria', [InstitucionController::class, 'galeria']);
Route::get('/api/contacto', [InstitucionController::class, 'contacto']);
