<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PelangganAuthController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

// Halaman utama & katalog publik
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');

// Autentikasi Pelanggan (User)
Route::get('/register', [PelangganAuthController::class, 'register'])
    ->name('pelanggan.register');

Route::post('/register', [PelangganAuthController::class, 'storeRegister'])
    ->name('pelanggan.register.store');

Route::get('/login', [PelangganAuthController::class, 'login'])
    ->name('pelanggan.login');

Route::post('/login', [PelangganAuthController::class, 'storeLogin'])
    ->name('pelanggan.login.store');

Route::post('/logout', [PelangganAuthController::class, 'logout'])
    ->middleware('pelanggan.auth')
    ->name('pelanggan.logout');

// Halaman User yang wajib login sebagai Pelanggan
Route::middleware('pelanggan.auth')->group(function () {
    Route::view('/custom', 'custom.index')->name('custom.index');
    Route::view('/pesanan', 'pesanan.index')->name('pesanan.index');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/riwayat-pesanan', [PesananController::class, 'index'])
        ->name('riwayat-pesanan.index');

    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/foto', [ProfilController::class, 'updatePhoto'])->name('profil.photo');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});
