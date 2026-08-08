<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TechStoreController;

Route::get('/', [TechStoreController::class, 'inicio'])->name('inicio');

Route::get('/nosotros', [TechStoreController::class, 'nosotros'])->name('nosotros');

Route::get('/productos', [TechStoreController::class, 'productos'])->name('productos');

Route::get('/contacto', [TechStoreController::class, 'contacto'])->name('contacto');