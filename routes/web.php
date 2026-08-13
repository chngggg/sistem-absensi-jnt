<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AbsensiQRController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    // ===== DASHBOARD =====
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ===== PROFILE ROUTES =====
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::patch('/password', [ProfileController::class, 'updatePassword'])->name('update-password');
        Route::get('/qr', [AbsensiQRController::class, 'showQR'])->name('qr');
        Route::get('/regenerate-qr', [ProfileController::class, 'regenerateQR'])->name('regenerate-qr');
    });

    // ===== QR ABSENSI ROUTES (Untuk Karyawan) =====
    Route::prefix('absensi')->name('absensi.')->group(function () {
        Route::get('/scan', [AbsensiQRController::class, 'scan'])->name('scan');
        Route::post('/qr/proses', [AbsensiQRController::class, 'proses'])->name('qr.proses');
        Route::post('/qr/generate/{id}', [AbsensiQRController::class, 'generate'])->name('qr.generate');
        Route::get('/qr/download/{id}', [AbsensiQRController::class, 'downloadQR'])->name('qr.download');
    });

    // ===== ADMIN ROUTES =====
    Route::middleware(['role:admin'])->group(function () {
        // Karyawan Resource
        Route::resource('karyawan', KaryawanController::class);
        Route::get('/karyawan/{id}/regenerate-qr', [KaryawanController::class, 'regenerateQR'])->name('karyawan.regenerate-qr');
        Route::get('/karyawan/export', [KaryawanController::class, 'export'])->name('karyawan.export');

        // Absensi Export
        Route::get('/absensi/export', [AbsensiController::class, 'export'])
            ->name('absensi.export');

        // Absensi Resource
        Route::resource('absensi', AbsensiController::class);
    });
});

require __DIR__ . '/auth.php';
