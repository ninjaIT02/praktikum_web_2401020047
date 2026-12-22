<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PermintaanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('permintaan.index')
        : redirect()->route('login');
});

// Hanya tamu (belum login) yang boleh mengakses halaman dan proses login.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Semua rute permintaan dan logout wajib login agar identitas user terverifikasi di server.
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/permintaan', [PermintaanController::class, 'index'])->name('permintaan.index');
    Route::post('/permintaan', [PermintaanController::class, 'store'])->name('permintaan.store');
    Route::get('/permintaan/{permintaan}', [PermintaanController::class, 'show'])->name('permintaan.show');
    Route::delete('/permintaan/{permintaan}', [PermintaanController::class, 'destroy'])->name('permintaan.destroy');
    Route::post('/permintaan/{permintaan}/putusan', [PermintaanController::class, 'putusan'])->name('permintaan.putusan');
});
