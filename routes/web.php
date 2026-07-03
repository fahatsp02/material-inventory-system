<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MaterialTransactionController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')->name('dashboard');

Route::resource('categories', CategoryController::class);
Route::resource('materials', MaterialController::class);
Route::resource('material-transactions', MaterialTransactionController::class);
