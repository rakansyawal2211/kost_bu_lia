<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\KamarController;

// ==========================================
// HALAMAN UTAMA (PUBLIK)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth User (Modal Login & Daftar di halaman utama)
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Auth Admin (Pemilik & Penjaga)
Route::get('/admin/login', [AuthController::class, 'adminLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');

// ==========================================
// AREA USER LOGIN (BOOKING, BAYAR, LAPORAN)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::post('/booking/{booking}/bayar', [BookingController::class, 'bayar'])->name('booking.bayar');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
    Route::patch('/laporan/{laporan}/status', [LaporanController::class, 'ubahStatus'])->name('laporan.status');
    Route::delete('/laporan/{laporan}', [LaporanController::class, 'destroy'])->name('laporan.destroy');
});

// ==========================================
// AREA ADMIN (PEMILIK & PENJAGA)
// ==========================================
Route::prefix('admin')
    ->middleware(['auth', 'role:pemilik,penjaga'])
    ->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        // Booking
        Route::patch('/booking/{booking}/terima', [BookingController::class, 'terima'])->name('admin.booking.terima');
        Route::patch('/booking/{booking}/tolak', [BookingController::class, 'tolak'])->name('admin.booking.tolak');
        Route::delete('/booking/reset', [BookingController::class, 'reset'])->name('admin.booking.reset');

        // Laporan Kerusakan
        Route::patch('/laporan/{laporan}/status', [LaporanController::class, 'ubahStatus'])->name('admin.laporan.status');
        Route::delete('/laporan/{laporan}', [LaporanController::class, 'destroy'])->name('admin.laporan.destroy');

        // Kamar
        Route::post('/kamar', [KamarController::class, 'store'])->name('admin.kamar.store');
        Route::patch('/kamar/{kamar}/toggle', [KamarController::class, 'toggleStatus'])->name('admin.kamar.toggle');

        // Khusus Pemilik (Pembayaran & Rekap)
        Route::middleware('role:pemilik')->group(function () {
            Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('admin.pembayaran.store');
            Route::delete('/pembayaran/{pembayaran}', [PembayaranController::class, 'destroy'])->name('admin.pembayaran.destroy');
        });
    });
