<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Support\ProdukVarianHarga;

class BerandaController extends Controller
{
    public function index()
    {
        $produk = Produk::where('status_produk', 'tersedia')->get();
        $kategori = Kategori::all();

        $allPrices = ProdukVarianHarga::loadAll();
        $varianHargaMap = [];
        foreach ($produk as $item) {
            $varianHargaMap[$item->id_produk] = ProdukVarianHarga::getForProduk($item, $allPrices);
        }

        return view('beranda', compact('produk', 'kategori', 'varianHargaMap'));
    }
}