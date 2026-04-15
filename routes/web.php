<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\BarangMasukController;

// 1. Route Default
Route::get('/', fn () => redirect()->route('landing'));

// 2. Route untuk Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/landing', function () {
        return view('landing_page');
    })->name('landing');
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
        
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        

        Route::resource('produk', ProdukController::class)->except(['show']);
        Route::patch('/produk/{id}/stok', [ProdukController::class, 'updateStok']);
        Route::post('/produk/import', [ProdukController::class, 'importExcel'])->name('produk.import');
        Route::get('/produk/export', [ProdukController::class, 'exportExcel'])->name('produk.export');
    
        Route::resource('pembelian', PembelianController::class);
        Route::resource('pembeli', PembeliController::class);
        Route::get('/pembelian/export/pdf/{id}', [PembelianController::class, 'exportPdf'])->name('pembelian.exportPdf');
        Route::get('/pembeli/cek/{no_hp}', [PembelianController::class, 'cekMember']);
        Route::get('/pembelian/export/excel', [PembelianController::class, 'exportExcel'])->name('pembelian.exportExcel');

    });

    // ==========================================
    // AREA KHUSUS ADMIN
    // ==========================================
    Route::middleware('role:admin')->group(function () {
        
        // HANYA Admin yang bisa mengakses menu Users dan Barang Masuk
        Route::resource('users', UserController::class);
        Route::resource('barang-masuk', BarangMasukController::class)->only(['index', 'create', 'store', 'destroy']);
        
    });

});