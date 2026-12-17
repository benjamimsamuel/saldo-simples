<?php

use App\Http\Controllers\LedgerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LedgerController::class, 'index'])->name('home');
Route::post('/lancamentos/{id?}', [LedgerController::class, 'save'])->whereNumber('id');
Route::delete('/lancamentos/{id}', [LedgerController::class, 'remove'])->whereNumber('id');
Route::post('/categorias/{id?}', [LedgerController::class, 'category'])->whereNumber('id');
Route::delete('/categorias/{id}', [LedgerController::class, 'removeCategory'])->whereNumber('id');
