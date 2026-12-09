<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    // SEMENTARA: hanya untuk menguji middleware, akan dihapus di langkah berikutnya
    Route::get('/uji/admin', fn () => 'Halaman khusus admin')->middleware('peran:admin');
    Route::get('/uji/developer', fn () => 'Halaman khusus developer')->middleware('peran:developer');
    Route::get('/uji/operator', fn () => 'Halaman khusus operator')->middleware('peran:operator');
});