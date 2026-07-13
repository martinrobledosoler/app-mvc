<?php

use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ServicioController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/productos');

Route::get('productos/export', [ProductoController::class, 'export'])->name('productos.export');
Route::resource('productos', ProductoController::class)->except('show');
Route::resource('servicios', ServicioController::class)->except('show');
