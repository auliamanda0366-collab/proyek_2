<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    private function dataPesanan()
    {
        return [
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
                'metode_pembayaran' => 'Transfer Bank (BCA)',
                'status_pembayaran' => 'Menunggu verifikasi',
                'bukti_pembayaran' => null,
                'nama_pengirim' => 'Rinjani',
                'rekening' => '1234-5678-9012',
                'waktu_transfer' => '09:42 WIB',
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
                'metode_pembayaran' => 'Transfer Bank',
                'status_pembayaran' => 'Terverifikasi',
                'bukti_pembayaran' => null,
                'nama_pengirim' => 'Awul',
                'rekening' => '-',
                'waktu_transfer' => '-',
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
                'metode_pembayaran' => 'Transfer Bank',
                'status_pembayaran' => 'Menunggu verifikasi',
                'bukti_pembayaran' => null,
                'nama_pengirim' => 'Dayat',
                'rekening' => '-',
                'waktu_transfer' => '-',
            ],
        ];
    }

    // Halaman daftar pesanan
    public function index()
    {
        $pesanans = $this->dataPesanan();

        return view('admin.pesanan.index', compact('pesanans'));
    }

    // Halaman verifikasi pembayaran
    public function verifikasi($kode)
    {
        $pesanans = $this->dataPesanan();

        $pesanan = collect($pesanans)->firstWhere('kode', $kode);

        if (!$pesanan) {
            abort(404);
        }

        return view('admin.pesanan.verifikasi', compact('pesanan'));
    }
}
