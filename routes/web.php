<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrdemDeServicoController;
use App\Http\Controllers\ClienteController;


Route::get('/', [OrdemDeServicoController::class, 'index']);

Route::get('/clientes/novo', [ClienteController::class, 'create'])->name('clientes.novo');  

Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');