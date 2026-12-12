<?php

use App\Http\Controllers\GoogleAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Memisahkan route untuk bagian User (Pelanggan) dan bagian Admin.
*/

// Fallback aman untuk menampilkan file upload (foto produk, bukti transfer, foto profil)
// dari storage/app/public meskipun symlink public/storage belum dibuat di Windows.
Route::get('/storage/{path}', function (string $path) {
    $baseDir = realpath(storage_path('app/public'));
    $targetFile = realpath(storage_path('app/public/' . ltrim($path, '/')));

    if (!$baseDir || !$targetFile || !str_starts_with($targetFile, $baseDir) || !is_file($targetFile)) {
        abort(404);
    }

    return response()->file($targetFile);
})->where('path', '.*')->name('storage.public');

// Google OAuth 2.0 untuk Pelanggan (User) dan Admin (Login & Register)
Route::get('/auth/google/{portal}/{intent}', [GoogleAuthController::class, 'redirect'])
    ->whereIn('portal', ['user', 'admin'])
    ->whereIn('intent', ['login', 'register'])
    ->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->name('auth.google.callback');

require __DIR__.'/user.php';
require __DIR__.'/admin.php';
