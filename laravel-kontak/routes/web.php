<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KontakController;

// LANGSUNG KE HALAMAN KONTAK
Route::get('/', [KontakController::class, 'index'])->name('kontak.home');

// Resource route untuk Kontak (index, create, store, dll)
Route::resource('kontak', KontakController::class);
