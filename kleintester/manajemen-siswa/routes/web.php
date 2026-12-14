<?php

use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiswaController::class, 'dashboard'])->name('dashboard');
Route::resource('siswas', SiswaController::class);
