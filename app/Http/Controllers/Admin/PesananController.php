<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = [
            [
                'kode' => 'BLM-20250524-09',
                'status' => 'Sedang Dirangkai',
                'harga' => 120000,
                'tanggal' => null,
                'pelanggan' => 'Rinjani',
                'telepon' => '0812-9876-5432',
                'produk' => 'Rustic Bouquet Medium',
                'deskripsi' => 'Wrap: Soft Purple • Ribbon: Off-White Satin',
                'gambar' => 'images/rustic-bouquet.jpg',
                'kartu' => 'Happy Graduation Aul, proudly cheering for you! 🎓💖',
                'jenis_kartu' => 'Kartu Ucapan',
                'status_kartu' => 'Siap',
                'aksi' => 'upload',
            ],
            [
                'kode' => 'BLM-20250524-08',
                'status' => 'Selesai',
                'harga' => 112000,
                'tanggal' => 'Hari ini • Estimasi 15.30 WIB',
                'pelanggan' => 'Awul',
                'telepon' => '0812-3456-7890',
                'produk' => 'Thumbelina Bouquet Medium',
                'deskripsi' => '10 Tangkai Mawar Pink Premium • Wrapping Blush',
                'gambar' => 'images/thumbelina-bouquet.jpg',
                'kartu' => 'Happy Birthday Jani, Wish You All The Best!',
                'jenis_kartu' => 'Kartu Ucapan Hand-written',
                'status_kartu' => 'Siap',
                'aksi' => 'detail',
            ],
            [
                'kode' => 'BLM-20250524-15',
                'status' => 'Perlu Konfirmasi',
                'harga' => 1250000,
                'tanggal' => 'Besok Pagi, 25 Mei • 09.00 WIB',
                'pelanggan' => 'Dayat',
                'telepon' => '0813-2211-9988',
                'produk' => 'Money Bouquet 20 Lembar Rp 50.000',
                'deskripsi' => 'Total Uang Asli: Rp1.000.000',
                'gambar' => 'images/money-bouquet.jpg',
                'kartu' => '',
                'jenis_kartu' => '',
                'status_kartu' => '',
                'aksi' => 'konfirmasi',
            ],
        ];

        return view('admin.pesanan.index', compact('pesanans'));
    }
}
