<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Support\ProdukVarianHarga;

class ProdukController extends Controller
{
    // Menampilkan katalog produk untuk pelanggan/user
    public function index()
    {
        $produk = Produk::with('kategori')
            ->where('status_produk', 'tersedia')
            ->get();
        $kategori = Kategori::all();

        $allPrices = ProdukVarianHarga::loadAll();
        $varianHargaMap = [];
        foreach ($produk as $item) {
            $varianHargaMap[$item->id_produk] = ProdukVarianHarga::getForProduk($item, $allPrices);
        }

        return view('produk.index', compact('produk', 'kategori', 'varianHargaMap'));
    }
}
