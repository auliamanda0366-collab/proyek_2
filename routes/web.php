
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\DashboardController;

// Halaman utama

Route::get('/', function () {
    $kategori = Kategori::all();
    $produk = Produk::with('kategori')->get();

    return view('beranda', compact('kategori', 'produk'));
})->name('beranda');

// AUTENTIKASI PELANGGAN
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

// KATALOG PRODUK
Route::resource('produk', ProdukController::class)
    ->except(['show']);

// CRUD KATEGORI
Route::resource('kategori', KategoriController::class)
    ->except(['show']);

// HALAMAN YANG WAJIB LOGIN
Route::middleware('pelanggan.auth')->group(function () {

    // CUSTOM
    Route::view('/custom', 'custom.index')
        ->name('custom.index');

    // KERANJANG
    Route::view('/pesanan', 'pesanan.index')
        ->name('pesanan.index');

    // CHECKOUT
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    // RIWAYAT PESANAN
    Route::get('/riwayat-pesanan', [PesananController::class, 'index'])
        ->name('riwayat-pesanan.index');
        // PROFIL
Route::view('/profil', 'profil.index')
    ->name('profil.index');


});

<<<<<<< HEAD
=======
// Registrasi
Route::get('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/register', [AuthController::class, 'storeRegister'])
    ->name('register.store');

// Login
Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'storeLogin'])
    ->name('login.store');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ADMIN
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Manajemen Pelanggan
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/{id}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{id}', [UserController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{id}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        // Manajemen Pesanan
        Route::get('/pesanan', [PesananController::class, 'index'])
            ->name('pesanan.index');

    });
>>>>>>> 9709455181afc74dacc5d2f8fd3ea2a58d692bb5
