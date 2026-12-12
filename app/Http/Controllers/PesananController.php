<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Support\Facades\Storage;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with(['detailPesanan.produk.kategori', 'pembayaran', 'pengiriman'])
            ->where('id_pelanggan', session('id_pelanggan'))
            ->latest('id_pesanan')
            ->get();

        return view('pesanan.index', compact('pesanans'));
    }

    // Endpoint polling ringan untuk sinkronisasi real-time dari Admin ke User
    public function liveStatus()
    {
        $disk = Storage::disk('local');
        $varianMtime = $disk->exists('produk_varian_harga.json') ? (int) $disk->lastModified('produk_varian_harga.json') : 0;
        $customMtime = $disk->exists('custom_buket_config.json') ? (int) $disk->lastModified('custom_buket_config.json') : 0;
        $storeMtime = $disk->exists('store_profile.json') ? (int) $disk->lastModified('store_profile.json') : 0;

        $totalProduk = Produk::count();
        $availableProduk = Produk::where('status_produk', 'tersedia')->count();
        $maxProdukId = (int) (Produk::max('id_produk') ?? 0);
        $maxProdukUpdated = (string) (Produk::max('updated_at') ?? '');
        $sumProdukHarga = (float) (Produk::sum('harga_produk') ?? 0);

        $catalogSig = md5(implode('|', [
            $totalProduk,
            $availableProduk,
            $maxProdukId,
            $maxProdukUpdated,
            $sumProdukHarga,
            $varianMtime,
            $storeMtime,
        ]));

        $customSig = md5(implode('|', [
            $customMtime,
            $storeMtime,
        ]));

        $ordersSig = null;
        $activeOrderCount = 0;
        $latestOrderStatus = null;

        if (session()->has('id_pelanggan')) {
            $idPelanggan = session('id_pelanggan');
            $orders = Pesanan::with('pembayaran')
                ->where('id_pelanggan', $idPelanggan)
                ->orderByDesc('id_pesanan')
                ->get(['id_pesanan', 'status_pesanan', 'updated_at']);

            $orderParts = [];
            foreach ($orders as $order) {
                $status = (string) ($order->status_pesanan ?? '');
                $payStatus = (string) ($order->pembayaran?->status_pembayaran ?? '');
                $orderParts[] = implode(':', [
                    $order->id_pesanan,
                    $status,
                    (string) ($order->updated_at ?? ''),
                    $payStatus,
                    (string) ($order->pembayaran?->updated_at ?? ''),
                ]);

                if (!in_array(strtolower($status), ['selesai', 'dibatalkan'], true)) {
                    $activeOrderCount++;
                }
            }

            $ordersSig = md5(implode('|', $orderParts));
            $firstOrder = $orders->first();
            $latestOrderStatus = $firstOrder?->status_pesanan;
        }

        return response()->json([
            'catalog_sig' => $catalogSig,
            'custom_sig' => $customSig,
            'orders_sig' => $ordersSig,
            'active_order_count' => $activeOrderCount,
            'latest_order_status' => $latestOrderStatus,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }
}
