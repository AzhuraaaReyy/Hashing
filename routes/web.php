<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ContentController;






Route::middleware('auth')->group(function () {
    Route::get('/main', [ContentController::class, 'index']);
    Route::get('/logout', [LoginController::class, 'logout']);
    Route::get('/decrypt', [ContentController::class, 'dekripsi'])->name('decrypt');
    Route::post('/decrypt/{id}', [ContentController::class, 'decrypt'])->name('ubah');
    Route::post('/encrypt/{id}', [ContentController::class, 'encrypt'])->name('enkrip');
    Route::get('/tabel', [ContentController::class, 'tabel'])->name('tabel');
});

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'login'])->name('login');
    Route::post('/', [LoginController::class, 'Auth'])->name('auth');
    Route::get('/register', [RegisterController::class, 'register']);
    Route::post('/register', [RegisterController::class, 'store'])->name('daftar');
});
