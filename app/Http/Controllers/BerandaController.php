<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;

class BerandaController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        $kategori = Kategori::all();

        return view('beranda', compact('produk', 'kategori'));
    }
}