<?php

use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiswaController::class, 'home'])->name('home');

Route::resource('siswa', SiswaController::class);
