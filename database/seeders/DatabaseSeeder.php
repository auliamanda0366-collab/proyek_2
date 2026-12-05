<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminSeeder::class);

        $bunga = Kategori::updateOrCreate(
            ['nama_kategori' => 'Buket Bunga'],
            [
                'deskripsi_kategori' => 'Fresh Floral',
                'gambar' => 'images/bunga-1.jpg',
            ]
        );

        $uang = Kategori::updateOrCreate(
            ['nama_kategori' => 'Buket Uang'],
            [
                'deskripsi_kategori' => 'Money Gift',
                'gambar' => 'images/bunga-2.jpg',
            ]
        );

        $snack = Kategori::updateOrCreate(
            ['nama_kategori' => 'Buket Snack'],
            [
                'deskripsi_kategori' => 'Sweet Treats',
                'gambar' => 'images/bunga-3.jpg',
            ]
        );

        Produk::updateOrCreate(
            ['nama_produk' => 'Rose Bouquet'],
            [
                'id_kategori' => $bunga->id_kategori,
                'deskripsi_produk' => 'Buket bunga mawar cantik',
                'harga_produk' => 150000,
                'stok_produk' => 12,
                'status_produk' => 'tersedia',
                'gambar' => 'images/bunga-4.jpg',
            ]
        );

        Produk::updateOrCreate(
            ['nama_produk' => 'Money Bouquet'],
            [
                'id_kategori' => $uang->id_kategori,
                'deskripsi_produk' => 'Buket uang handmade',
                'harga_produk' => 200000,
                'stok_produk' => 8,
                'status_produk' => 'tersedia',
                'gambar' => 'images/bunga-5.jpg',
            ]
        );

        Produk::updateOrCreate(
            ['nama_produk' => 'Snack Bouquet'],
            [
                'id_kategori' => $snack->id_kategori,
                'deskripsi_produk' => 'Buket snack spesial',
                'harga_produk' => 100000,
                'stok_produk' => 0,
                'status_produk' => 'habis',
                'gambar' => 'images/bunga-6.jpg',
            ]
        );

        Produk::updateOrCreate(
            ['nama_produk' => 'Sweet Flower'],
            [
                'id_kategori' => $bunga->id_kategori,
                'deskripsi_produk' => 'Buket bunga cantik dan elegan',
                'harga_produk' => 175000,
                'stok_produk' => 5,
                'status_produk' => 'tersedia',
                'gambar' => 'images/bunga-7.jpg',
            ]
        );
    }
}
