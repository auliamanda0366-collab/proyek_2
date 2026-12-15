<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CustomController as AdminCustomController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\ProfilController as AdminProfilController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\PasswordResetOtpController;
use Illuminate\Support\Facades\Route;

// Autentikasi Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'login'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'storeLogin'])->name('login.store');

    Route::get('/register', [AdminAuthController::class, 'register'])->name('register');
    Route::post('/register', [AdminAuthController::class, 'storeRegister'])->name('register.store');

    Route::get('/lupa-password', [PasswordResetOtpController::class, 'showAdminRequest'])->name('password.request');
    Route::post('/lupa-password/kirim-kode', [PasswordResetOtpController::class, 'sendAdminCode'])->name('password.send');
    Route::get('/lupa-password/verifikasi', [PasswordResetOtpController::class, 'showAdminVerify'])->name('password.verify.form');
    Route::post('/lupa-password/reset', [PasswordResetOtpController::class, 'resetAdminPassword'])->name('password.reset');

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->middleware('admin')
        ->name('logout');
});

// Halaman Admin (wajib login sebagai Admin)
Route::middleware('admin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::redirect('/', '/admin/dashboard');

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        Route::post('/dashboard/sameday', [DashboardController::class, 'updateSameDayLimit'])
            ->name('dashboard.sameday');

        // Manajemen Pelanggan
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');

        // Manajemen Produk
        Route::resource('produk', AdminProdukController::class)->except(['show']);
        Route::patch('/produk/{id}/toggle-status', [AdminProdukController::class, 'toggleStatus'])
            ->name('produk.toggle-status');

        // Manajemen Custom Buket
        Route::get('/custom', [AdminCustomController::class, 'index'])
            ->name('custom.index');
        Route::post('/custom', [AdminCustomController::class, 'update'])
            ->name('custom.update');
        Route::post('/custom/inspirasi', [AdminCustomController::class, 'storeInspiration'])
            ->name('custom.inspirasi.store');
        Route::post('/custom/inspirasi/baru', [AdminCustomController::class, 'storeCustomInspiration'])
            ->name('custom.inspirasi.store-custom');
        Route::post('/custom/inspirasi/{id}/update', [AdminCustomController::class, 'updateInspiration'])
            ->name('custom.inspirasi.update');
        Route::post('/custom/inspirasi/{id}/gambar', [AdminCustomController::class, 'updateInspirationImage'])
            ->name('custom.inspirasi.update-image');
        Route::delete('/custom/inspirasi/{id}', [AdminCustomController::class, 'destroyInspiration'])
            ->name('custom.inspirasi.destroy');

        // Manajemen Pesanan
        Route::get('/pesanan', [AdminPesananController::class, 'index'])
            ->name('pesanan.index');
        Route::get('/pesanan/live-status', [AdminPesananController::class, 'liveStatus'])
            ->name('pesanan.live-status');
        Route::get('/pesanan/{kode}/verifikasi', [AdminPesananController::class, 'verifikasi'])
            ->name('pesanan.verifikasi');
        Route::post('/pesanan/{kode}/terima', [AdminPesananController::class, 'terima'])
            ->name('pesanan.terima');
        Route::post('/pesanan/{kode}/tolak', [AdminPesananController::class, 'tolak'])
            ->name('pesanan.tolak');
        Route::post('/pesanan/{kode}/selesai', [AdminPesananController::class, 'selesai'])
            ->name('pesanan.selesai');

        // Profil Admin, Identitas Usaha & Pengaturan Kata Sandi
        Route::get('/profil', [AdminProfilController::class, 'index'])
            ->name('profil.index');
        Route::put('/profil/akun', [AdminProfilController::class, 'updateAkun'])
            ->name('profil.akun');
        Route::post('/profil/avatar', [AdminProfilController::class, 'uploadAvatar'])
            ->name('profil.avatar');
        Route::put('/profil/usaha', [AdminProfilController::class, 'updateUsaha'])
            ->name('profil.usaha');
        Route::post('/profil/logo', [AdminProfilController::class, 'uploadLogo'])
            ->name('profil.logo');
        Route::put('/profil/password', [AdminProfilController::class, 'updatePassword'])
            ->name('profil.password');
    });
