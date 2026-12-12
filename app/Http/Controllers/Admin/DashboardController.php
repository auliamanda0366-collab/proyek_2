<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    private const SAMEDAY_FILE = 'sameday_limit.json';

    private function formatShortAmount(float $amount): string
    {
        if ($amount >= 1_000_000) {
            return rtrim(rtrim(number_format($amount / 1_000_000, 1, '.', ''), '0'), '.') . 'M';
        }
        if ($amount >= 1_000) {
            return round($amount / 1_000) . 'K';
        }

        return (string) round($amount);
    }

    private function getSameDayLimit(): string
    {
        if (Storage::disk('local')->exists(self::SAMEDAY_FILE)) {
            $data = json_decode(Storage::disk('local')->get(self::SAMEDAY_FILE), true);
            if (!empty($data['limit'])) {
                return (string) $data['limit'];
            }
        }

        return '14:00';
    }

    public function updateSameDayLimit(Request $request)
    {
        $validated = $request->validate([
            'same_day_limit' => 'required|date_format:H:i',
            'bulan' => 'nullable|string|max:10',
        ]);

        Storage::disk('local')->put(self::SAMEDAY_FILE, json_encode([
            'limit' => $validated['same_day_limit'],
        ], JSON_PRETTY_PRINT));

        $params = [];
        if (!empty($validated['bulan'])) {
            $params['bulan'] = $validated['bulan'];
        }

        return redirect()->route('admin.dashboard', $params)
            ->with('success', 'Batas waktu order sameday berhasil diperbarui menjadi pukul ' . $validated['same_day_limit'] . ' WIB.');
    }

    public function index(Request $request)
    {
        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $now = Carbon::now();
        $monthOptions = [
            ['value' => 'all', 'label' => 'Semua Periode'],
        ];
        for ($i = 0; $i < 12; $i++) {
            $m = $now->copy()->subMonths($i);
            $label = ($i === 0 ? 'Bulan Ini: ' : '') . $monthNames[$m->month] . ' ' . $m->year;
            $monthOptions[] = [
                'value' => $m->format('Y-m'),
                'label' => $label,
            ];
        }

        $requestedMonth = (string) $request->input('bulan', $now->format('Y-m'));
        $selectedMonthOption = collect($monthOptions)->firstWhere('value', $requestedMonth);

        if ($selectedMonthOption) {
            $selectedMonthKey = $selectedMonthOption['value'];
            $selectedMonthLabel = $selectedMonthOption['label'];
        } elseif (preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $requestedMonth, $matches)) {
            $selectedMonthKey = $requestedMonth;
            $selectedMonthLabel = $monthNames[(int) $matches[2]] . ' ' . $matches[1];
        } else {
            $selectedMonthKey = $monthOptions[1]['value'];
            $selectedMonthLabel = $monthOptions[1]['label'];
        }

        // Ringkasan toko dari database
        $totalCustomers = Pelanggan::count();

        // Ambil pembayaran yang sudah diverifikasi admin
        $verifiedQuery = Pembayaran::with(['pesanan.detailPesanan.produk.kategori'])
            ->where(function ($q) {
                $q->whereIn('status_pembayaran', ['Terverifikasi', 'Lunas', 'terverifikasi', 'lunas']);
            });

        if ($selectedMonthKey !== 'all') {
            [$year, $month] = explode('-', $selectedMonthKey);
            $verifiedQuery->whereYear('created_at', (int) $year)
                ->whereMonth('created_at', (int) $month);
        }

        $verifiedPayments = $verifiedQuery->latest('id_pembayaran')->get();

        // 1. Gross Penjualan & Total Produk Terjual
        $grossSales = (float) $verifiedPayments->sum('jumlah_pembayaran');
        $totalProductsSold = (int) $verifiedPayments->sum(function (Pembayaran $pay) {
            $details = $pay->pesanan?->detailPesanan ?? collect();
            if ($details->isNotEmpty()) {
                return (int) $details->sum('jumlah');
            }

            return (int) ($pay->pesanan?->jumlah_pesanan ?? 1);
        });

        // 2. Tren Penghasilan Harian (12 hari terakhir dalam periode)
        $endDate = $selectedMonthKey === 'all'
            ? $now->copy()->endOfDay()
            : Carbon::createFromFormat('Y-m', $selectedMonthKey)->endOfMonth()->min($now->copy()->endOfDay());
        $startDate = $endDate->copy()->subDays(11)->startOfDay();

        $dailyTotals = [];
        for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
            $dailyTotals[$d->format('Y-m-d')] = [
                'date' => $d->format('d'),
                'full' => $d->format('d') . ' ' . substr($monthNames[$d->month], 0, 3),
                'raw' => 0.0,
            ];
        }

        foreach ($verifiedPayments as $pay) {
            if ($pay->created_at) {
                $key = $pay->created_at->format('Y-m-d');
                if (isset($dailyTotals[$key])) {
                    $dailyTotals[$key]['raw'] += (float) $pay->jumlah_pembayaran;
                }
            }
        }

        $maxDaily = max(array_column($dailyTotals, 'raw') ?: [0]);
        $peakDays = [];
        $dailySales = [];

        foreach ($dailyTotals as $day) {
            $isPeak = $maxDaily > 0 && $day['raw'] === $maxDaily;
            if ($isPeak) {
                $peakDays[] = $day['full'];
            }
            $height = $maxDaily > 0
                ? max(8, (int) round(($day['raw'] / $maxDaily) * 88))
                : 10;

            $dailySales[] = [
                'date' => $day['date'],
                'height' => $height,
                'amount' => $this->formatShortAmount($day['raw']),
                'highlight' => $isPeak,
            ];
        }

        $peakLabel = !empty($peakDays)
            ? 'Puncak: ' . implode(' • ', array_slice($peakDays, 0, 2))
            : 'Belum ada penjualan';

        // 3. Penjualan per Kategori
        $categoryTotals = [];
        foreach ($verifiedPayments as $pay) {
            $pesanan = $pay->pesanan;
            $details = $pesanan?->detailPesanan ?? collect();

            if ($details->isEmpty()) {
                $catName = 'Custom Buket';
                if (!isset($categoryTotals[$catName])) {
                    $categoryTotals[$catName] = ['amount' => 0.0, 'orders' => 0];
                }
                $categoryTotals[$catName]['amount'] += (float) $pay->jumlah_pembayaran;
                $categoryTotals[$catName]['orders'] += 1;
            } else {
                $seenOrderCats = [];
                foreach ($details as $detail) {
                    $catName = $detail->produk?->kategori?->nama_kategori ?? 'Lainnya';
                    if (!isset($categoryTotals[$catName])) {
                        $categoryTotals[$catName] = ['amount' => 0.0, 'orders' => 0];
                    }
                    $categoryTotals[$catName]['amount'] += (float) $detail->subtotal;
                    if (!isset($seenOrderCats[$catName])) {
                        $categoryTotals[$catName]['orders'] += 1;
                        $seenOrderCats[$catName] = true;
                    }
                }
            }
        }

        uasort($categoryTotals, fn ($a, $b) => $b['amount'] <=> $a['amount']);
        $totalCategoryAmount = array_sum(array_column($categoryTotals, 'amount'));
        $palette = ['#98465D', '#D77D91', '#526B50', '#A39A96', '#C98A9C'];

        $categories = [];
        $idx = 0;
        foreach ($categoryTotals as $name => $info) {
            $pct = $totalCategoryAmount > 0
                ? (int) round(($info['amount'] / $totalCategoryAmount) * 100)
                : 0;
            $categories[] = [
                'name' => $name,
                'percentage' => $pct,
                'amount' => $info['amount'],
                'orders' => $info['orders'],
                'color' => $palette[$idx % count($palette)],
            ];
            $idx++;
        }

        // 4. Mutasi Finansial Terakhir (5 pembayaran terverifikasi terbaru)
        $transactions = $verifiedPayments->take(5)->map(function (Pembayaran $pay) use ($monthNames) {
            $order = $pay->pesanan;
            $datePart = $order?->created_at ? $order->created_at->format('Ymd') : ($pay->created_at?->format('Ymd') ?? date('Ymd'));
            $orderCode = '#BLM-' . $datePart . '-' . str_pad((string) ($order?->id_pesanan ?? $pay->id_pesanan), 2, '0', STR_PAD_LEFT);
            $dt = $pay->updated_at ?? $pay->created_at;
            $formattedDate = $dt
                ? $dt->format('d') . ' ' . substr($monthNames[$dt->month], 0, 3) . ' ' . $dt->format('Y, H:i') . ' WIB'
                : '-';

            return [
                'order' => $orderCode,
                'date' => $formattedDate,
                'amount' => (float) $pay->jumlah_pembayaran,
                'method' => $pay->metode_pembayaran ?? 'Transfer Bank',
                'status' => $order?->status_pesanan ?? $pay->status_pembayaran,
            ];
        })->values()->all();

        $sameDayLimit = $this->getSameDayLimit();

        return view('admin.dashboard', compact(
            'totalCustomers',
            'totalProductsSold',
            'grossSales',
            'dailySales',
            'peakLabel',
            'categories',
            'transactions',
            'sameDayLimit',
            'monthOptions',
            'selectedMonthKey',
            'selectedMonthLabel'
        ));
    }
}
