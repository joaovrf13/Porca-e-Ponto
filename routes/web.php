<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrdemDeServicoController;
use App\Http\Controllers\ClienteController;


Route::get('/', [OrdemDeServicoController::class, 'index']);

Route::get('/cliente/novo', [ClienteController::class, 'create'])->name('cliente');

Route::post('/cliente', [ClienteController::class, 'store'])->name('cliente.store');

Route::get('/cliente', [ClienteController::class, 'index'])->name('cliente.index');

