<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil jumlah pelanggan dari tabel pelanggan & users (role customer)
        $totalCustomers = Pelanggan::count() + User::where('role', 'customer')->count();

        // Data sementara sampai tabel transaksi terhubung penuh
        $grossSales = 28450000;

        $dailySales = [
            ['date' => '13', 'height' => 22, 'amount' => '1.2M'],
            ['date' => '14', 'height' => 30, 'amount' => '1.5M'],
            ['date' => '15', 'height' => 36, 'amount' => '1.8M'],
            ['date' => '16', 'height' => 48, 'amount' => '2.3M'],
            ['date' => '17', 'height' => 63, 'amount' => '2.9M'],
            ['date' => '18', 'height' => 88, 'amount' => '3.4M', 'highlight' => true],
            ['date' => '19', 'height' => 55, 'amount' => '2.5M'],
            ['date' => '20', 'height' => 25, 'amount' => '1.3M'],
            ['date' => '21', 'height' => 32, 'amount' => '1.6M'],
            ['date' => '22', 'height' => 43, 'amount' => '2.1M'],
            ['date' => '23', 'height' => 62, 'amount' => '2.8M'],
            ['date' => '24', 'height' => 88, 'amount' => '3.2M', 'highlight' => true],
        ];

        $categories = [
            [
                'name' => 'Fresh Flower Bouquets',
                'percentage' => 44,
                'amount' => 15200000,
                'orders' => 62,
                'color' => '#98465D',
            ],
            [
                'name' => 'Custom Money Bouquets',
                'percentage' => 29,
                'amount' => 9800000,
                'orders' => 34,
                'color' => '#D77D91',
            ],
            [
                'name' => 'Graduation Specials',
                'percentage' => 18,
                'amount' => 6100000,
                'orders' => 28,
                'color' => '#526B50',
            ],
            [
                'name' => 'Snack & Mini Keepsakes',
                'percentage' => 9,
                'amount' => 3100000,
                'orders' => 18,
                'color' => '#A39A96',
            ],
        ];

        $transactions = [
            [
                'order' => '#BLM-20250',
                'date' => '24 Mei 2025, 10:18 WIB',
                'amount' => 235000,
                'method' => 'QRIS',
                'status' => 'Selesai',
            ],
            [
                'order' => '#BLM-20251',
                'date' => '24 Mei 2025, 09:40 WIB',
                'amount' => 210000,
                'method' => 'Transfer Bank',
                'status' => 'Selesai',
            ],
        ];

        $sameDayLimit = '14:00';

        return view('admin.dashboard', compact(
            'totalCustomers',
            'grossSales',
            'dailySales',
            'categories',
            'transactions',
            'sameDayLimit'
        ));
    }
}
