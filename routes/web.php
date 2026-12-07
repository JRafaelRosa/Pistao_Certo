<?php

use App\Http\Controllers\VeiculoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/veiculos', [VeiculoController::class, 'index'])->name('veiculos.index');
Route::get('veiculo/{id}', [VeiculoController::class, 'veiculos_show'])->name('veiculos.show');
Route::post('veiculo/{id}/calcular_preco/', [VeiculoController::class, 'calcular_preco'])->name('veiculos.calcular');
