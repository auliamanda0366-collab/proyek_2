<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with(['detailPesanan.produk', 'pembayaran', 'pengiriman'])
            ->where('id_pelanggan', session('id_pelanggan'))
            ->latest()
            ->get();

        return view('pesanan.riwayat', compact('pesanans'));
    }
}
