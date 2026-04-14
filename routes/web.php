<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\UserController;

// 1. Route Default
Route::get('/', fn () => redirect()->route('login'));

// 2. Route untuk Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// 3. Route untuk Authenticated User (Sudah Login)
Route::middleware('auth')->group(function () {
    
    // Route Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ==========================================
    // AREA BERSAMA (Admin & Kasir)
    // ==========================================
    Route::middleware('role:admin,kasir')->group(function () {
        
        // Dashboard digabung menjadi satu rute
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        // Hak akses ke menu Produk dan Pembelian
        Route::resource('produk', ProdukController::class);
        Route::resource('pembelian', PembelianController::class);
        // Route untuk cek member via AJAX
        Route::get('/pembeli/cek/{no_hp}', [PembelianController::class, 'cekMember']);
        
    });

    // ==========================================
    // AREA KHUSUS ADMIN
    // ==========================================
    Route::middleware('role:admin')->group(function () {
        
        // HANYA Admin yang bisa mengakses menu Users
        Route::resource('users', UserController::class);
        
    });

});