<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $filter = $request->input('filter', 'semua');
        $sort = $request->input('sort', 'nama_asc');

        $allowedSorts = ['nama_asc', 'nama_desc', 'order_terbanyak', 'belanja_tertinggi', 'terbaru'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'nama_asc';
        }

        $query = Pelanggan::with(['pesanan.pembayaran', 'pesanan.detailPesanan.produk'])
            ->withCount('pesanan')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%");
                });
            })
            ->when($filter === 'aktif', function ($query) {
                $query->whereHas('pesanan', function ($q) {
                    $q->whereNotIn('status_pesanan', ['Selesai', 'selesai', 'Dibatalkan', 'dibatalkan']);
                });
            })
            ->when($filter === 'pernah_order', function ($query) {
                $query->has('pesanan');
            });

        match ($sort) {
            'nama_desc' => $query->orderBy('nama', 'desc'),
            'order_terbanyak' => $query->orderByDesc('pesanan_count')->orderBy('nama', 'asc'),
            'belanja_tertinggi' => $query->orderByDesc(
                Pembayaran::selectRaw('COALESCE(SUM(pembayaran.jumlah_pembayaran), 0)')
                    ->join('pesanan', 'pembayaran.id_pesanan', '=', 'pesanan.id_pesanan')
                    ->whereColumn('pesanan.id_pelanggan', 'pelanggan.id_pelanggan')
            )->orderBy('nama', 'asc'),
            'terbaru' => $query->latest('id_pelanggan'),
            default => $query->orderBy('nama', 'asc'),
        };

        $users = $query->paginate(10)->withQueryString();

        return view('admin.pelanggan.index', compact('users', 'filter', 'sort'));
    }
}
