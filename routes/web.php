<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminBukuController;
use App\Http\Controllers\AdminDendaController;
use App\Http\Controllers\AdminPeminjamanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PenggunaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

// Autentikasi
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// PENGGUNA
Route::middleware(['loginManual', 'roleManual:pengguna'])->group(function () {
    Route::get('/dashboard', [PenggunaController::class, 'dashboard'])->name('dashboard');
    Route::get('/buku', [KatalogController::class, 'index'])->name('pengguna.buku.index');

    Route::prefix('pengguna/peminjaman')
        ->name('pengguna.peminjaman.')
        ->group(function () {
            Route::get('/', [PeminjamanController::class, 'index'])->name('index');
            Route::post('/', [PeminjamanController::class, 'store'])->name('store');
            Route::get('/{id}', [PeminjamanController::class, 'show'])->name('show');
            Route::delete('/{id}', [PeminjamanController::class, 'destroy'])->name('destroy');
        });

    // Transaksi lama tetap tersedia tanpa menghapus route atau datanya.
    Route::prefix('pengguna/transaksi')
        ->name('pengguna.transaksi.')
        ->group(function () {
            Route::get('/', [PenggunaController::class, 'index'])->name('index');
            Route::get('/create', [PenggunaController::class, 'create'])->name('create');
            Route::post('/', [PenggunaController::class, 'store'])->name('store');
            Route::get('/{id}', [PenggunaController::class, 'show'])->name('show');
            Route::delete('/{id}', [PenggunaController::class, 'destroy'])->name('destroy');
        });
});

// ADMIN
Route::middleware(['loginManual', 'roleManual:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::prefix('peminjaman')->name('peminjaman.')->group(function () {
        Route::get('/', [AdminPeminjamanController::class, 'index'])->name('index');
        Route::get('/{id}', [AdminPeminjamanController::class, 'show'])->name('show');
        Route::put('/{id}', [AdminPeminjamanController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminPeminjamanController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('denda')->name('denda.')->group(function () {
        Route::get('/', [AdminDendaController::class, 'index'])->name('index');
        Route::get('/anggota/{userId}', [AdminDendaController::class, 'show'])->name('show');
        Route::put('/anggota/{userId}/lunas', [AdminDendaController::class, 'lunasSemua'])->name('lunas-semua');
        Route::put('/{id}/lunas', [AdminDendaController::class, 'lunas'])->name('lunas');
        Route::put('/{id}/bebaskan', [AdminDendaController::class, 'bebaskan'])->name('bebaskan');
    });

    Route::prefix('buku')->name('buku.')->group(function () {
        Route::get('/', [AdminBukuController::class, 'index'])->name('index');
        Route::get('/create', [AdminBukuController::class, 'create'])->name('create');
        Route::post('/', [AdminBukuController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminBukuController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminBukuController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminBukuController::class, 'destroy'])->name('destroy');
    });

    // Transaksi lama tetap tersedia tanpa menghapus route atau datanya.
    Route::prefix('transaksi')->name('transaksi.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/{id}', [AdminController::class, 'show'])->name('show');
        Route::put('/{id}', [AdminController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminController::class, 'destroy'])->name('destroy');
    });
});