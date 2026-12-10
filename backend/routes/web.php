<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LampiranController;
use App\Http\Controllers\PermintaanController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Master\PenggunaController;
use App\Http\Controllers\Master\PerangkatDaerahController;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/permintaan', [PermintaanController::class, 'index'])->name('permintaan.index');

    // Hanya operator yang boleh mengajukan, mengubah, dan menghapus
    Route::middleware('peran:operator')->group(function () {
        Route::get('/permintaan/buat', [PermintaanController::class, 'create'])->name('permintaan.create');
        Route::post('/permintaan', [PermintaanController::class, 'store'])->name('permintaan.store');
        Route::get('/permintaan/{permintaan}/edit', [PermintaanController::class, 'edit'])->name('permintaan.edit');
        Route::put('/permintaan/{permintaan}', [PermintaanController::class, 'update'])->name('permintaan.update');
        Route::delete('/permintaan/{permintaan}', [PermintaanController::class, 'destroy'])->name('permintaan.destroy');
    });

    Route::get('/permintaan/{permintaan}', [PermintaanController::class, 'show'])->name('permintaan.show');
    Route::post('/permintaan/{permintaan}/status', [StatusController::class, 'ubah'])->name('permintaan.status');
    Route::get('/lampiran/{lampiran}', [LampiranController::class, 'unduh'])->name('lampiran.unduh');

    Route::middleware('peran:admin')->prefix('master')->name('master.')->group(function () {
    Route::resource('perangkat-daerah', PerangkatDaerahController::class)
        ->parameters(['perangkat-daerah' => 'perangkatDaerah'])
        ->except('show')->names('perangkat');

    Route::resource('pengguna', PenggunaController::class)
        ->parameters(['pengguna' => 'pengguna'])
        ->except('show')->names('pengguna');
    });
});