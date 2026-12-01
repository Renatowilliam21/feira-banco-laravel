<?php

use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'inicio')->name('inicio');

// Etapa 00: os produtos ficam na SESSÃO (somem quando a sessão acaba)
#Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
#Route::get('/produtos/create', [ProdutoController::class, 'create'])->name('produtos.create');
#Route::post('/produtos', [ProdutoController::class, 'store'])->name('produtos.store');

Route::resource('produtos', ProdutoController::class);