
<?php

use Illuminate\Support\Facades\Route;
use App\Models\Kategori;
use App\Models\Produk;

use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PelangganAuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PesananController;

// BERANDA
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

