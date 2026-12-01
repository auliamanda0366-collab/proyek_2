<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produk;

class StokProdukSeeder extends Seeder
{
    public function run(): void
    {
        $stokProduk = [
            'Rose Bouquet' => 12,
            'Money Bouquet' => 8,
            'Snack Bouquet' => 0,
            'Sweet Flower' => 5,
        ];

        foreach ($stokProduk as $nama => $stok) {
            Produk::where('nama_produk', $nama)
                ->update([
                    'stok_produk' => $stok,
                    'status_produk' => $stok > 0 ? 'tersedia' : 'habis',
                ]);
        }
    }
}

