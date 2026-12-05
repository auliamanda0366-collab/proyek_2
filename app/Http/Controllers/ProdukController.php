<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;

class ProdukController extends Controller
{
    // Menampilkan katalog produk untuk pelanggan/user
    public function index()
    {
        $produk = Produk::with('kategori')->get();
        $kategori = Kategori::all();

        return view('produk.index', compact('produk', 'kategori'));
    }
}
