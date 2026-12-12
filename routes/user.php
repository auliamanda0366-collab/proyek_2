<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PasswordResetOtpController;
use App\Http\Controllers\PelangganAuthController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

// Halaman utama & katalog publik
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/live-status', [PesananController::class, 'liveStatus'])->name('user.live-status');

// Autentikasi Pelanggan (User)
Route::get('/register', [PelangganAuthController::class, 'register'])
    ->name('pelanggan.register');

Route::post('/register', [PelangganAuthController::class, 'storeRegister'])
    ->name('pelanggan.register.store');

Route::get('/login', [PelangganAuthController::class, 'login'])
    ->name('pelanggan.login');

Route::post('/login', [PelangganAuthController::class, 'storeLogin'])
    ->name('pelanggan.login.store');

Route::get('/lupa-password', [PasswordResetOtpController::class, 'showUserRequest'])
    ->name('pelanggan.password.request');
Route::post('/lupa-password/kirim-kode', [PasswordResetOtpController::class, 'sendUserCode'])
    ->name('pelanggan.password.send');
Route::get('/lupa-password/verifikasi', [PasswordResetOtpController::class, 'showUserVerify'])
    ->name('pelanggan.password.verify.form');
Route::post('/lupa-password/reset', [PasswordResetOtpController::class, 'resetUserPassword'])
    ->name('pelanggan.password.reset');

Route::post('/logout', [PelangganAuthController::class, 'logout'])
    ->middleware('pelanggan.auth')
    ->name('pelanggan.logout');

// Halaman User yang wajib login sebagai Pelanggan
Route::middleware('pelanggan.auth')->group(function () {
    Route::get('/custom', function () {
        $customConfig = \App\Support\CustomBuketConfig::load();

        return view('custom.index', compact('customConfig'));
    })->name('custom.index');
    Route::view('/keranjang', 'keranjang.index')->name('keranjang.index');

    Route::get('/pesanan', [PesananController::class, 'index'])
        ->name('pesanan.index');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/{id}/konfirmasi', [CheckoutController::class, 'konfirmasi'])->name('checkout.konfirmasi');
    Route::post('/checkout/{id}/konfirmasi', [CheckoutController::class, 'storeKonfirmasi'])->name('checkout.konfirmasi.store');

    Route::get('/riwayat-pesanan', [PesananController::class, 'index'])
        ->name('riwayat-pesanan.index');

    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/foto', [ProfilController::class, 'updatePhoto'])->name('profil.photo');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});
