<?php

use App\Http\Controllers\KosController;
use App\Http\Controllers\PenyewaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenjualController;
use Illuminate\Support\Facades\Route;

// Halaman Utama - Menampilkan daftar kos
Route::get('/', [KosController::class, 'index'])->name('home');

// Grup Route untuk Guest (Hanya bisa diakses jika BELUM login)
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    // Register
    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});


// Tambahkan Middleware 'auth' agar wajib login
// Tambahkan Middleware 'auth' agar wajib login
Route::middleware(['auth'])->group(function () {

    // Grup untuk pemilik (penjual)
    Route::prefix('penjual')->name('penjual.')->group(function () {
        Route::get('/dashboard', [PenjualController::class, 'dashboard'])->name('dashboard');
        Route::get('/tambah-kos', [PenjualController::class, 'create'])->name('tambah_kos');
        Route::post('/tambah-kos', [PenjualController::class, 'store'])->name('store_kos');
        Route::get('/pesanan', [PenjualController::class, 'pesanan'])->name('pesanan');
        Route::post('/pesanan/{id}/{status}', [PenjualController::class, 'konfirmasiBooking'])->name('konfirmasi_booking');
        Route::get('/data-kos', [PenjualController::class, 'data_kos'])->name('data_kos');
        Route::delete('/hapus-kos/{id}', [PenjualController::class, 'destroy'])->name('hapus_kos');
    });

    // Grup untuk Penyewa (Pembeli) - Middleware 'auth' sudah diwarisi dari luar
    Route::prefix('penyewa')->name('penyewa.')->group(function () {
        Route::get('/dashboard', [PenyewaController::class, 'dashboard'])->name('dashboard');
        Route::get('/booking', [PenyewaController::class, 'booking'])->name('booking');
        Route::post('/booking/{id_kos}', [PenyewaController::class, 'storeBooking'])->name('store_booking');
    });
});

// Halaman Detail Kos
Route::get('/kos/{id}', [KosController::class, 'show'])->name('kos.detail');

// Logout (Hanya bisa diakses jika SUDAH login)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
