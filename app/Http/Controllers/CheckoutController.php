<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::find(session('id_pelanggan'));

        return view('checkout.index', compact('pelanggan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jumlah_pesanan' => 'nullable|integer|min:1',
            'catatan_custom' => 'nullable|string|max:1000',
        ]);

        Pesanan::create([
            'id_pelanggan' => session('id_pelanggan'),
            'jumlah_pesanan' => $validated['jumlah_pesanan'] ?? 1,
            'catatan_custom' => $validated['catatan_custom'] ?? null,
            'status_pesanan' => 'menunggu_konfirmasi',
        ]);

        return redirect()->route('riwayat-pesanan.index')
            ->with('success', 'Pesanan berhasil dibuat!');
    }
}
