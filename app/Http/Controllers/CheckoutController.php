<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Support\ProdukVarianHarga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CheckoutController extends Controller
{
    private const PROOF_META_FILE = 'bukti_pembayaran_meta.json';

    public static function paymentMethods(): array
    {
        return [
            [
                'key' => 'BRI',
                'label' => 'BRI 0028 0111 0281 508 a/n Tia Aulia Cahyani',
                'channel' => 'BRI',
                'number' => '0028 0111 0281 508',
                'copy_number' => '002801110281508',
                'holder' => 'Tia Aulia Cahyani',
                'icon' => 'fa-building-columns',
            ],
            [
                'key' => 'ShopeePay',
                'label' => 'ShopeePay 089661159171 a/n Tia Aulia Cahyani',
                'channel' => 'ShopeePay',
                'number' => '089661159171',
                'copy_number' => '089661159171',
                'holder' => 'Tia Aulia Cahyani',
                'icon' => 'fa-wallet',
            ],
            [
                'key' => 'Dana',
                'label' => 'Dana 089661159171 a/n Aris Sugianto',
                'channel' => 'Dana',
                'number' => '089661159171',
                'copy_number' => '089661159171',
                'holder' => 'Aris Sugianto',
                'icon' => 'fa-mobile-screen-button',
            ],
        ];
    }

    public function index()
    {
        $pelanggan = Pelanggan::find(session('id_pelanggan'));
        $paymentMethods = self::paymentMethods();

        return view('checkout.index', compact('pelanggan', 'paymentMethods'));
    }

    public function store(Request $request)
    {
        $allowedMethods = array_column(self::paymentMethods(), 'label');

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string|max:255',
            'catatan_custom' => 'nullable|string|max:1000',
            'metode_pembayaran' => 'required|string|in:' . implode(',', $allowedMethods),
            'cart_items' => 'nullable|string',
        ]);

        $cartItems = json_decode($validated['cart_items'] ?? '[]', true);
        if (!is_array($cartItems) || count($cartItems) === 0) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $allVariantPrices = ProdukVarianHarga::loadAll();
        $resolvedItems = [];
        $totalQty = 0;
        $totalAmount = 0;
        $customNotes = [];

        foreach ($cartItems as $item) {
            $qty = max(1, (int) ($item['qty'] ?? 1));
            $price = max(0, (float) ($item['price'] ?? 0));

            $rawProductId = $item['productId'] ?? null;
            $rawId = $item['id'] ?? null;
            $sizeKey = isset($item['size']) ? strtolower(trim((string) $item['size'])) : null;

            if (!is_numeric($rawProductId)) {
                if (is_numeric($rawId)) {
                    $rawProductId = (int) $rawId;
                } elseif (is_string($rawId) && preg_match('/^(\d+)-(small|medium|large)$/i', $rawId, $matches)) {
                    $rawProductId = (int) $matches[1];
                    if (!$sizeKey) {
                        $sizeKey = strtolower($matches[2]);
                    }
                }
            }

            $matchedProduk = is_numeric($rawProductId)
                ? Produk::find((int) $rawProductId)
                : null;

            if ($matchedProduk && in_array($sizeKey, ['small', 'medium', 'large'], true)) {
                $varianHarga = ProdukVarianHarga::getForProduk($matchedProduk, $allVariantPrices);
                $price = (float) $varianHarga[$sizeKey];
            }

            $totalQty += $qty;
            $totalAmount += $qty * $price;

            if (!empty($item['details'])) {
                $itemName = (string) ($item['name'] ?? 'Buket');
                $itemDetails = trim((string) $item['details']);
                if ($sizeKey && in_array($sizeKey, ['small', 'medium', 'large'], true) && strcasecmp($itemDetails, 'Ukuran: ' . $sizeKey) === 0) {
                    $cleanName = trim((string) preg_replace('/\s*\((Small|Medium|Large)\)\s*$/i', '', $itemName));
                    $customNotes[] = $cleanName . ' — Ukuran ' . ucfirst($sizeKey);
                } else {
                    $customNotes[] = $itemName . ': ' . $itemDetails;
                }
            } elseif ($sizeKey && in_array($sizeKey, ['small', 'medium', 'large'], true)) {
                $cleanName = trim((string) preg_replace('/\s*\((Small|Medium|Large)\)\s*$/i', '', (string) ($item['name'] ?? 'Buket')));
                $customNotes[] = $cleanName . ' — Ukuran ' . ucfirst($sizeKey);
            }

            $resolvedItems[] = [
                'produk' => $matchedProduk,
                'qty' => $qty,
                'price' => $price,
            ];
        }

        $catatanParts = array_filter([
            trim((string) ($validated['catatan_custom'] ?? '')) ?: null,
            !empty($customNotes) ? '[DETAIL] ' . implode(' | ', $customNotes) : null,
        ]);

        $draftItems = [];
        foreach ($resolvedItems as $resolved) {
            $draftItems[] = [
                'id_produk' => $resolved['produk'] ? (int) $resolved['produk']->id_produk : null,
                'qty' => $resolved['qty'],
                'price' => $resolved['price'],
            ];
        }

        $token = 'draft-' . bin2hex(random_bytes(8));
        $drafts = session('pending_checkouts', []);
        $drafts[$token] = [
            'token' => $token,
            'id_pelanggan' => session('id_pelanggan'),
            'jumlah_pesanan' => max(1, $totalQty),
            'total_amount' => $totalAmount,
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'catatan_custom' => !empty($catatanParts) ? implode("\n", $catatanParts) : null,
            'items' => $draftItems,
            'created_at' => now()->toDateTimeString(),
        ];
        session(['pending_checkouts' => $drafts]);

        return redirect()->route('checkout.konfirmasi', $token);
    }

    public function konfirmasi($id)
    {
        $pelanggan = Pelanggan::find(session('id_pelanggan'));
        $paymentMethods = self::paymentMethods();

        if (is_string($id) && str_starts_with($id, 'draft-')) {
            $drafts = session('pending_checkouts', []);
            $draft = $drafts[$id] ?? null;

            if (!$draft || (string) ($draft['id_pelanggan'] ?? '') !== (string) session('id_pelanggan')) {
                return redirect()->route('keranjang.index')
                    ->with('error', 'Sesi checkout tidak ditemukan atau sudah selesai. Silakan checkout ulang.');
            }

            $pesanan = (object) [
                'id_pesanan' => $id,
                'jumlah_pesanan' => $draft['jumlah_pesanan'] ?? 1,
                'pembayaran' => (object) [
                    'jumlah_pembayaran' => $draft['total_amount'] ?? 0,
                    'metode_pembayaran' => $draft['metode_pembayaran'] ?? 'Transfer Bank',
                    'status_pembayaran' => 'Menunggu bukti',
                ],
                'detailPesanan' => collect(),
            ];

            $selectedMethod = collect($paymentMethods)
                ->firstWhere('label', $draft['metode_pembayaran'] ?? null);

            $isDraft = true;

            return view('checkout.konfirmasi', compact('pesanan', 'pelanggan', 'selectedMethod', 'isDraft'));
        }

        $pesanan = Pesanan::with(['pembayaran', 'detailPesanan.produk'])
            ->where('id_pelanggan', session('id_pelanggan'))
            ->findOrFail($id);

        $selectedMethod = collect($paymentMethods)
            ->firstWhere('label', $pesanan->pembayaran?->metode_pembayaran);

        $isDraft = false;

        return view('checkout.konfirmasi', compact('pesanan', 'pelanggan', 'selectedMethod', 'isDraft'));
    }

    public function storeKonfirmasi(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_pengirim' => 'required|string|max:100',
            'bank_asal' => 'required|string|max:100',
            'tanggal_transfer' => 'required|date',
            'nominal_transfer' => 'required|numeric|min:0',
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        if (is_string($id) && str_starts_with($id, 'draft-')) {
            $drafts = session('pending_checkouts', []);
            $draft = $drafts[$id] ?? null;

            if (!$draft || (string) ($draft['id_pelanggan'] ?? '') !== (string) session('id_pelanggan')) {
                return redirect()->route('keranjang.index')
                    ->with('error', 'Sesi checkout sudah berakhir. Silakan ulangi proses checkout.');
            }

            $storedPath = 'storage/' . $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

            $pesanan = Pesanan::create([
                'id_pelanggan' => session('id_pelanggan'),
                'jumlah_pesanan' => max(1, (int) ($draft['jumlah_pesanan'] ?? 1)),
                'catatan_custom' => $draft['catatan_custom'] ?? null,
                'status_pesanan' => 'Menunggu Konfirmasi',
            ]);

            foreach ($draft['items'] ?? [] as $draftItem) {
                $prodId = $draftItem['id_produk'] ?? null;
                if ($prodId && Produk::where('id_produk', (int) $prodId)->exists()) {
                    $qty = max(1, (int) ($draftItem['qty'] ?? 1));
                    $price = max(0, (float) ($draftItem['price'] ?? 0));
                    DetailPesanan::create([
                        'id_produk' => (int) $prodId,
                        'id_pesanan' => $pesanan->id_pesanan,
                        'jumlah' => $qty,
                        'harga' => $price,
                        'subtotal' => $qty * $price,
                    ]);
                }
            }

            Pembayaran::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'jumlah_pembayaran' => (float) ($draft['total_amount'] ?? $validated['nominal_transfer']),
                'metode_pembayaran' => $draft['metode_pembayaran'] ?? $validated['bank_asal'],
                'status_pembayaran' => 'Menunggu verifikasi',
            ]);

            unset($drafts[$id]);
            session(['pending_checkouts' => $drafts]);
        } else {
            $pesanan = Pesanan::with('pembayaran')
                ->where('id_pelanggan', session('id_pelanggan'))
                ->findOrFail($id);

            $storedPath = 'storage/' . $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

            if ($pesanan->pembayaran) {
                $pesanan->pembayaran->update([
                    'status_pembayaran' => 'Menunggu verifikasi',
                ]);
            } else {
                Pembayaran::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'jumlah_pembayaran' => (float) $validated['nominal_transfer'],
                    'metode_pembayaran' => $validated['bank_asal'],
                    'status_pembayaran' => 'Menunggu verifikasi',
                ]);
            }

            $pesanan->update([
                'status_pesanan' => 'Menunggu Konfirmasi',
            ]);
        }

        $meta = [];
        if (Storage::disk('local')->exists(self::PROOF_META_FILE)) {
            $decoded = json_decode(Storage::disk('local')->get(self::PROOF_META_FILE), true);
            if (is_array($decoded)) {
                $meta = $decoded;
            }
        }

        $meta[(string) $pesanan->id_pesanan] = [
            'nama_pengirim' => $validated['nama_pengirim'],
            'bank_asal' => $validated['bank_asal'],
            'tanggal_transfer' => $validated['tanggal_transfer'],
            'nominal_transfer' => (float) $validated['nominal_transfer'],
            'bukti_pembayaran' => $storedPath,
            'uploaded_at' => now()->toDateTimeString(),
        ];

        Storage::disk('local')->put(self::PROOF_META_FILE, json_encode($meta, JSON_PRETTY_PRINT));

        return redirect()->route('pesanan.index')
            ->with('clear_cart', true)
            ->with('success', 'Bukti pembayaran berhasil dikirim! Pesanan Anda sudah masuk ke admin dan akan diverifikasi dalam 1x24 jam.');
    }
}
