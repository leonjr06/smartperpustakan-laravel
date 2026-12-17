<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;

// ========================================
// HALAMAN ABSENSI PENGUNJUNG
// ========================================

// Halaman utama absensi
Route::get('/', [AttendanceController::class, 'index'])
    ->name('attendance.index');

// Menyimpan absensi pengunjung
Route::post('/absensi', [AttendanceController::class, 'store'])
    ->name('attendance.store');

// Mencatat jam keluar pengunjung
Route::post('/absensi/{attendance}/checkout', [AttendanceController::class, 'checkout'])
    ->name('attendance.checkout');


// ========================================
// LOGIN DAN LOGOUT ADMIN
// ========================================

Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ========================================
// HALAMAN KHUSUS ADMIN
// ========================================

Route::middleware('auth')->group(function () {

    // Dashboard Admin
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Riwayat Absensi
    Route::get('/riwayat', [AttendanceController::class, 'history'])
        ->name('attendance.history');

    // Detail Absensi
    Route::get('/absensi/{attendance}', [AttendanceController::class, 'show'])
        ->name('attendance.show');

    // Form Edit Absensi
    Route::get('/absensi/{attendance}/edit', [AttendanceController::class, 'edit'])
        ->name('attendance.edit');

    // Update Data Absensi
    Route::put('/absensi/{attendance}', [AttendanceController::class, 'update'])
        ->name('attendance.update');

    // Hapus Data Absensi
    Route::delete('/absensi/{attendance}', [AttendanceController::class, 'destroy'])
        ->name('attendance.destroy');

});
