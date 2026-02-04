<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UtilityController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;

Route::redirect('/', '/utilities'); //Envía a home a la vista de utilidades
Route::get('/utilities', [UtilityController::class, 'index'])->name('utilities.index');
Route::resource('/providers', ProviderController::class);
Route::resource('/incomes', IncomeController::class);
Route::resource('/expenses', ExpenseController::class);
