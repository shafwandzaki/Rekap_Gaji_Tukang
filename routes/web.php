<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\PekerjaController;
use App\Http\Controllers\RekapController;
use Illuminate\Support\Facades\Route;

// Hanya untuk yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'tampil'])->name('login');
    Route::post('/login', [LoginController::class, 'proses']);
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/logout', [LoginController::class, 'keluar'])->name('logout');

    Route::resource('jabatan', JabatanController::class)->except('show');
    Route::resource('pekerja', PekerjaController::class);
    Route::get('rekap/{rekap}/export', [RekapController::class, 'export'])->name('rekap.export');
    Route::resource('rekap', RekapController::class);
});

Route::get('/maintenance', function () {
        return view('maintenance');
    });