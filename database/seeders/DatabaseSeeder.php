<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori;
use App\Models\Produk;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =========================
        // 3 KATEGORI
        // =========================

        $bunga = Kategori::create([
            'nama' => 'Buket Bunga',
            'deskripsi' => 'Fresh Floral',
            'gambar' => 'images/bunga-1.jpg'
        ]);

        $uang = Kategori::create([
            'nama' => 'Buket Uang',
            'deskripsi' => 'Money Gift',
            'gambar' => 'images/bunga-2.jpg'
        ]);

        $snack = Kategori::create([
            'nama' => 'Buket Snack',
            'deskripsi' => 'Sweet Treats',
            'gambar' => 'images/bunga-3.jpg'
        ]);


        // =========================
        // 4 PRODUK
        // =========================

        Produk::create([
            'kategori_id' => $bunga->id,
            'nama' => 'Rose Bouquet',
            'deskripsi' => 'Buket bunga mawar cantik',
            'harga' => 150000,
            'gambar' => 'images/bunga-4.jpg'
        ]);

        Produk::create([
            'kategori_id' => $uang->id,
            'nama' => 'Money Bouquet',
            'deskripsi' => 'Buket uang handmade',
            'harga' => 200000,
            'gambar' => 'images/bunga-5.jpg'
        ]);

        Produk::create([
            'kategori_id' => $snack->id,
            'nama' => 'Snack Bouquet',
            'deskripsi' => 'Buket snack spesial',
            'harga' => 100000,
            'gambar' => 'images/bunga-6.jpg'
        ]);

        Produk::create([
            'kategori_id' => $bunga->id,
            'nama' => 'Sweet Flower',
            'deskripsi' => 'Buket bunga cantik dan elegan',
            'harga' => 175000,
            'gambar' => 'images/bunga-7.jpg'
        ]);
    }
}