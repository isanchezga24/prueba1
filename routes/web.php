<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutoaController;

Route::get('/', [AutoaController::class, 'index'])->name('autoa.index');
Route::get('/autoa/create', [AutoaController::class, 'create'])->name('autoa.create');
Route::post('/autoa', [AutoaController::class, 'store'])->name('autoa.store');
Route::delete('/autoa/{id}', [AutoaController::class, 'destroy'])->name('autoa.destroy');
Route::get('/search', [AutoaController::class, 'search'])->name('autoa.search');
Route::get('/advanced-search', [AutoaController::class, 'advancedSearch'])->name('autoa.advanced');