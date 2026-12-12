<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Support\OrderNoteParser;
use Illuminate\Support\Facades\Storage;

class PesananController extends Controller
{
    private const PROOF_META_FILE = 'bukti_pembayaran_meta.json';

    private function loadProofMeta(): array
    {
        if (!Storage::disk('local')->exists(self::PROOF_META_FILE)) {
            return [];
        }

        $decoded = json_decode(Storage::disk('local')->get(self::PROOF_META_FILE), true);

        return is_array($decoded) ? $decoded : [];
    }

    private function formatKode(Pesanan $order): string
    {
        $datePart = $order->created_at ? $order->created_at->format('Ymd') : date('Ymd');

        return 'BLM-' . $datePart . '-' . str_pad((string) $order->id_pesanan, 2, '0', STR_PAD_LEFT);
    }

    private function mapOrder(Pesanan $order, array $allMeta): array
    {
        $meta = $allMeta[(string) $order->id_pesanan] ?? [];
        $firstDetail = $order->detailPesanan?->first();
        $firstProduk = $firstDetail?->produk;
        $extraCount = max(0, ($order->detailPesanan?->count() ?? 0) - 1);

        $produkNama = $firstProduk?->nama_produk
            ? $firstProduk->nama_produk . ($extraCount > 0 ? " (+{$extraCount} lainnya)" : '')
            : 'Pesanan Buket TAC Floristry';

        $harga = ($order->pembayaran && $order->pembayaran->jumlah_pembayaran)
            ? (float) $order->pembayaran->jumlah_pembayaran
            : (float) ($order->detailPesanan?->sum('subtotal') ?? ($meta['nominal_transfer'] ?? 0));

        $parsedNote = OrderNoteParser::parse($order->catatan_custom);

        return [
            'id_pesanan' => $order->id_pesanan,
            'kode' => $this->formatKode($order),
            'status' => $order->status_pesanan ?? 'Menunggu Konfirmasi',
            'harga' => $harga,
            'tanggal' => $order->created_at?->format('d M Y • H:i') . ' WIB',
            'pelanggan' => $order->pelanggan?->nama ?? 'Pelanggan',
            'telepon' => $order->pelanggan?->no_hp ?? '-',
            'produk' => $produkNama,
            'deskripsi' => ($order->jumlah_pesanan ?? 1) . ' item' . ($firstProduk?->deskripsi_produk ? ' • ' . $firstProduk->deskripsi_produk : ''),
            'rincian_item' => $parsedNote['rincian_item'],
            'gambar' => $firstProduk?->gambar,
            'kartu' => $parsedNote['kartu_ucapan'],
            'jenis_kartu' => 'Kartu Ucapan',
            'status_kartu' => '',
            'metode_pembayaran' => $order->pembayaran?->metode_pembayaran ?? '-',
            'status_pembayaran' => $order->pembayaran?->status_pembayaran ?? 'Menunggu bukti',
            'bukti_pembayaran' => $meta['bukti_pembayaran'] ?? null,
            'nama_pengirim' => $meta['nama_pengirim'] ?? ($order->pelanggan?->nama ?? '-'),
            'rekening' => $meta['bank_asal'] ?? ($order->pembayaran?->metode_pembayaran ?? '-'),
            'waktu_transfer' => $meta['tanggal_transfer'] ?? ($order->created_at?->format('d M Y, H:i') . ' WIB'),
        ];
    }

    private function findOrderByKode(string $kode): ?Pesanan
    {
        $orders = Pesanan::with(['pelanggan', 'pembayaran', 'detailPesanan.produk'])->get();

        return $orders->first(fn (Pesanan $order) => $this->formatKode($order) === $kode);
    }

    private function submittedOrdersQuery()
    {
        return Pesanan::where(function ($q) {
            $q->whereNull('status_pesanan')
                ->orWhereNotIn('status_pesanan', ['Menunggu Pembayaran', 'menunggu pembayaran']);
        })->where(function ($q) {
            $q->whereDoesntHave('pembayaran')
                ->orWhereHas('pembayaran', function ($pq) {
                    $pq->whereNotIn('status_pembayaran', ['Menunggu bukti', 'menunggu bukti']);
                });
        });
    }

    // Halaman daftar pesanan (hanya pesanan yang sudah kirim bukti pembayaran)
    public function index()
    {
        $allMeta = $this->loadProofMeta();
        $orders = $this->submittedOrdersQuery()
            ->with(['pelanggan', 'pembayaran', 'detailPesanan.produk'])
            ->latest('id_pesanan')
            ->get();

        $pesanans = $orders->map(fn (Pesanan $order) => $this->mapOrder($order, $allMeta))->all();

        return view('admin.pesanan.index', compact('pesanans'));
    }

    // Halaman verifikasi pembayaran
    public function verifikasi($kode)
    {
        $order = $this->findOrderByKode($kode);

        if (!$order) {
            abort(404);
        }

        $pesanan = $this->mapOrder($order, $this->loadProofMeta());

        return view('admin.pesanan.verifikasi', compact('pesanan'));
    }

    // Admin konfirmasi / terima pembayaran
    public function terima($kode)
    {
        $order = $this->findOrderByKode($kode);

        if (!$order) {
            abort(404);
        }

        $allMeta = $this->loadProofMeta();
        $meta = $allMeta[(string) $order->id_pesanan] ?? [];

        $nominal = ($order->pembayaran && $order->pembayaran->jumlah_pembayaran)
            ? (float) $order->pembayaran->jumlah_pembayaran
            : (float) ($order->detailPesanan?->sum('subtotal') ?: ($meta['nominal_transfer'] ?? 0));

        $metode = $order->pembayaran?->metode_pembayaran
            ?: ($meta['bank_asal'] ?? 'Transfer Bank');

        Pembayaran::updateOrCreate(
            ['id_pesanan' => $order->id_pesanan],
            [
                'jumlah_pembayaran' => $nominal,
                'metode_pembayaran' => $metode,
                'status_pembayaran' => 'Terverifikasi',
            ]
        );

        $order->update([
            'status_pesanan' => 'Sedang Dibuat',
        ]);

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Pembayaran berhasil dikonfirmasi! Status pesanan sekarang Sedang Dibuat.');
    }

    // Admin tolak pembayaran
    public function tolak($kode)
    {
        $order = $this->findOrderByKode($kode);

        if (!$order) {
            abort(404);
        }

        $allMeta = $this->loadProofMeta();
        $meta = $allMeta[(string) $order->id_pesanan] ?? [];

        $nominal = ($order->pembayaran && $order->pembayaran->jumlah_pembayaran)
            ? (float) $order->pembayaran->jumlah_pembayaran
            : (float) ($order->detailPesanan?->sum('subtotal') ?: ($meta['nominal_transfer'] ?? 0));

        $metode = $order->pembayaran?->metode_pembayaran
            ?: ($meta['bank_asal'] ?? 'Transfer Bank');

        Pembayaran::updateOrCreate(
            ['id_pesanan' => $order->id_pesanan],
            [
                'jumlah_pembayaran' => $nominal,
                'metode_pembayaran' => $metode,
                'status_pembayaran' => 'Ditolak',
            ]
        );

        $order->update([
            'status_pesanan' => 'Dibatalkan',
        ]);

        return redirect()->route('admin.pesanan.index')
            ->with('error', 'Pembayaran ditolak dan pesanan dibatalkan.');
    }

    // Admin tandai pesanan selesai
    public function selesai($kode)
    {
        $order = $this->findOrderByKode($kode);

        if (!$order) {
            abort(404);
        }

        $order->update([
            'status_pesanan' => 'Selesai',
        ]);

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil ditandai sebagai Selesai.');
    }

    // Endpoint polling ringan untuk auto-refresh & notifikasi live di panel Admin
    public function liveStatus()
    {
        $submittedQuery = $this->submittedOrdersQuery();
        $totalOrders = (clone $submittedQuery)->count();
        $latestOrder = (clone $submittedQuery)->with('pelanggan')->latest('id_pesanan')->first();
        $latestOrderId = (int) ($latestOrder?->id_pesanan ?? 0);
        $latestOrderUpdated = (string) ((clone $submittedQuery)->max('updated_at') ?? '');
        $latestPaymentUpdated = (string) (Pembayaran::whereNotIn('status_pembayaran', ['Menunggu bukti', 'menunggu bukti'])->max('updated_at') ?? '');
        $proofMtime = Storage::disk('local')->exists(self::PROOF_META_FILE)
            ? (int) Storage::disk('local')->lastModified(self::PROOF_META_FILE)
            : 0;

        $notifCount = (clone $submittedQuery)
            ->where(function ($q) {
                $q->whereNull('status_pesanan')
                    ->orWhereNotIn('status_pesanan', [
                        'Sedang Dibuat', 'sedang dibuat',
                        'Sedang Dirangkai', 'sedang dirangkai',
                        'Dikirim', 'dikirim',
                        'Selesai', 'selesai',
                        'Dibatalkan', 'dibatalkan',
                    ]);
            })
            ->where(function ($q) {
                $q->whereDoesntHave('pembayaran')
                    ->orWhereHas('pembayaran', function ($pq) {
                        $pq->whereNotIn('status_pembayaran', [
                            'Terverifikasi', 'terverifikasi',
                            'Lunas', 'lunas',
                            'Ditolak', 'ditolak',
                        ]);
                    });
            })
            ->count();

        $signature = md5(implode('|', [
            $totalOrders,
            $latestOrderId,
            $latestOrderUpdated,
            $latestPaymentUpdated,
            $proofMtime,
            $notifCount,
        ]));

        return response()->json([
            'signature' => $signature,
            'total_orders' => $totalOrders,
            'latest_order_id' => $latestOrderId,
            'latest_customer' => $latestOrder?->pelanggan?->nama ?? 'Pelanggan',
            'notif_count' => $notifCount,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }
}
