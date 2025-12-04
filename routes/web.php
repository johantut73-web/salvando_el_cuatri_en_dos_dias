<?php

use App\Http\Controllers\PeliculaController;
use Illuminate\Support\Facades\Route;

Route::get( '/cartelera',  [PeliculaController::class, 'cartelera']);
route::get('/ver', [PeliculaController::class, 'cartelera']);