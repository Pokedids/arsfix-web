<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\SukuCadangController;
use App\Http\Controllers\PesananPerbaikanController;
use App\Http\Controllers\TransaksiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

// Redirect awal
Route::get('/', function () {
    return auth()->check() ? redirect()->route('pesanan.index') : redirect()->route('login');
});


// ==========================================
// SEMUA ROUTE YANG MEMBUTUHKAN LOGIN (AUTH)
// ==========================================
Route::middleware('auth')->group(function () {

    // 1. Data Pelanggan
    Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
        Route::get('/', [PelangganController::class, 'index'])->name('index');
        Route::get('/create', [PelangganController::class, 'create'])->name('create');
        Route::post('/', [PelangganController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [PelangganController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PelangganController::class, 'update'])->name('update'); // Route update yang sebelumnya terlewat
        Route::delete('/{id}', [PelangganController::class, 'destroy'])->name('destroy');
    });

    // 2. Data Suku Cadang
    Route::prefix('suku-cadang')->name('suku-cadang.')->group(function () {
        Route::get('/', [SukuCadangController::class, 'index'])->name('index');
        Route::get('/create', [SukuCadangController::class, 'create'])->name('create');
        Route::post('/', [SukuCadangController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [SukuCadangController::class, 'edit'])->name('edit');
        Route::put('/{id}', [SukuCadangController::class, 'update'])->name('update');
        Route::delete('/{id}', [SukuCadangController::class, 'destroy'])->name('destroy');
    });

    // 3. Pesanan Perbaikan
    Route::prefix('pesanan')->name('pesanan.')->group(function () {
        Route::get('/', [PesananPerbaikanController::class, 'index'])->name('index');
        Route::get('/search', [PesananPerbaikanController::class, 'search'])->name('search'); // Posisikan sebelum {id}
        Route::get('/create', [PesananPerbaikanController::class, 'create'])->name('create');
        Route::post('/', [PesananPerbaikanController::class, 'store'])->name('store');
        Route::get('/{id}/show', [PesananPerbaikanController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PesananPerbaikanController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PesananPerbaikanController::class, 'update'])->name('update');
        Route::delete('/{id}', [PesananPerbaikanController::class, 'destroy'])->name('destroy');
        Route::patch('/{id}/cancel', [PesananPerbaikanController::class, 'cancel'])->name('cancel');
    });

    // 4. Transaksi
    Route::prefix('transaksi')->name('transaksi.')->group(function () {
        Route::get('/', [TransaksiController::class, 'index'])->name('index');
        Route::get('/create', [TransaksiController::class, 'create'])->name('create');
        Route::post('/', [TransaksiController::class, 'store'])->name('store');
        Route::get('/{id}', [TransaksiController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [TransaksiController::class, 'edit'])->name('edit');
        Route::put('/{id}', [TransaksiController::class, 'update'])->name('update');
        Route::delete('/{id}', [TransaksiController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/struk', [TransaksiController::class, 'cetakStruk'])->name('struk'); // Perbaikan bug URL bertumpuk
    });

    // 5. Profile (Bawaan Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';