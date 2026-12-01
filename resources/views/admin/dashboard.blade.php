
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - TAC Floristry</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Konfigurasi Tailwind CSS -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        blush: '#FFF7F7',
                        pinksoft: '#FCEAEC',
                        pinkmain: '#D77D91',
                        mauve: '#98465D',
                        mauvedark: '#853B52',
                        ink: '#30252A',
                        muted: '#88777C',
                        sage: '#D3E8D0',
                        sageDark: '#526B50'
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif']
                    }
                }
            }
        }
    </script>

    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #FFF7F7;
        }

        .chart-bar {
            transition: height .3s ease;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="min-h-screen text-ink"
      x-data="dashboardData()">

@php
    // Data grafik penjualan
    $dailySales = $dailySales ?? [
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

    // Data kategori penjualan
    $categories = $categories ?? [
        [
            'name' => 'Fresh Flower Bouquets',
            'percentage' => 44,
            'amount' => 15200000,
            'orders' => 62,
            'color' => '#98465D'
        ],
        [
            'name' => 'Custom Money Bouquets',
            'percentage' => 29,
            'amount' => 9800000,
            'orders' => 34,
            'color' => '#D77D91'
        ],
        [
            'name' => 'Graduation Specials',
            'percentage' => 18,
            'amount' => 6100000,
            'orders' => 28,
            'color' => '#526B50'
        ],
        [
            'name' => 'Snack & Mini Keepsakes',
            'percentage' => 9,
            'amount' => 3100000,
            'orders' => 18,
            'color' => '#A39A96'
        ],
    ];

    // Data mutasi finansial
    $transactions = $transactions ?? [
        [
            'order' => '#BLM-20250',
            'date' => '24 Mei 2025, 10:18 WIB',
            'amount' => 235000,
            'method' => 'QRIS',
            'status' => 'Selesai'
        ],
        [
            'order' => '#BLM-20250',
            'date' => '24 Mei 2025, 09:40 WIB',
            'amount' => 210000,
            'method' => 'Transfer Bank',
            'status' => 'Selesai'
        ],
    ];

    $grossSales = $grossSales ?? 28450000;
    $sameDayLimit = $sameDayLimit ?? '14.00';
@endphp

<!-- HEADER -->
<header class="sticky top-0 z-40 border-b border-pink-100 bg-white/90 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-3">

        <!-- Logo -->
        <a href="{{ url('/admin/dashboard') }}"
           class="flex h-14 w-14 items-center justify-center rounded-full border-2 border-pink-100 bg-pink-50 text-center">
            <div>
                <p class="font-serif text-lg font-bold leading-4">TAC</p>
                <p class="font-serif text-[9px] italic">Floristry</p>
                <p class="mt-1 text-[5px] tracking-widest text-mauve">BOUQUET & GIFT</p>
            </div>
        </a>

        <div class="flex items-center gap-5">

            <!-- Notifikasi -->
            <button type="button"
                    class="relative rounded-full p-2 text-mauve hover:bg-pink-50"
                    aria-label="Notifikasi">
                <svg class="h-6 w-6" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-4.5-5.8V4a1.5 1.5 0 0 0-3 0v1.2A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 0 1-6 0"/>
                </svg>

                <span class="absolute -right-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-mauve text-[11px] font-bold text-white">
                    4
                </span>
            </button>

            <!-- Avatar -->
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-pink-100 text-mauve">
                <svg class="h-6 w-6" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M20 21a8 8 0 0 0-16 0m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/>
                </svg>
            </div>
        </div>
    </div>
</header>


<!-- MAIN CONTENT -->
<main class="mx-auto max-w-6xl space-y-10 px-5 pb-32 pt-5">

    <!-- FILTER BULAN -->
    <section class="space-y-4">

        <div class="relative w-fit" @click.outside="monthOpen = false">

            <button @click="monthOpen = !monthOpen"
                    class="flex min-w-56 items-center justify-between gap-3 rounded-full bg-white px-4 py-2.5 shadow-sm">

                <svg class="h-6 w-6 text-mauve" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="1.8">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M16 3v4M8 3v4M3 10h18"/>
                </svg>

                <span class="text-center text-sm font-semibold"
                      x-text="selectedMonth">
                    Bulan Ini: Mei 2025
                </span>

                <svg class="h-5 w-5 text-muted" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path d="m6 9 6 6 6-6" stroke-width="2"
                          stroke-linecap="round"/>
                </svg>
            </button>

            <div x-cloak x-show="monthOpen"
                 x-transition
                 class="absolute left-0 top-full z-30 mt-2 w-full rounded-2xl border border-pink-100 bg-white p-2 shadow-xl">

                <template x-for="month in months" :key="month">
                    <button @click="selectedMonth = month; monthOpen = false"
                            class="block w-full rounded-xl px-3 py-2 text-left text-sm hover:bg-pink-50"
                            x-text="month">
                    </button>
                </template>
            </div>
        </div>

        <div>
            <h1 class="font-serif text-3xl font-bold leading-tight text-ink md:text-4xl">
                Laporan Penjualan Toko
            </h1>

            <p class="mt-1 max-w-xl text-sm leading-6 text-muted md:text-base">
                Pantau omzet bersih, margin keuntungan, dan performa TAC Floristry Anda.
            </p>
        </div>
    </section>


    <!-- KARTU OMZET -->
    <section>
        <div class="flex items-center justify-between rounded-[30px] bg-gradient-to-r from-white via-pink-50 to-[#F5D7DE] p-7 shadow-sm md:p-9">

            <div>
                <p class="text-xs font-medium tracking-wide text-[#69565C] md:text-sm">
                    GROSS PENJUALAN TAC FLORISTRY
                </p>

                <h2 class="mt-3 font-serif text-3xl font-bold text-ink md:text-4xl">
                    Rp {{ number_format($grossSales, 0, ',', '.') }}
                </h2>
            </div>

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#EBCBD3] text-mauve">

                <svg class="h-7 w-7" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24" stroke-width="1.8">
                    <rect x="3" y="6" width="18" height="13" rx="2"/>
                    <circle cx="12" cy="12.5" r="3"/>
                    <path d="M6 9h1m10 7h1M7 4h14"/>
                </svg>
            </div>
        </div>
    </section>

    <!-- TOTAL PELANGGAN -->
    <section>
        <div class="rounded-[30px] bg-white p-7 shadow-sm md:p-9">
            <p class="text-sm font-medium text-muted">
                TOTAL PELANGGAN
                </p>

                    <h2 class="mt-3 font-serif text-3xl font-bold text-mauve md:text-4xl">
                        {{ number_format($totalCustomers, 0, ',', '.') }}
                    </h2>

                <p class="mt-2 text-sm text-muted">
                Pelanggan yang terdaftar di TAC Floristry
            </p>
        </div>
    </section>


    <!-- GRAFIK PENGHASILAN HARIAN -->
    <section class="bg-white p-5 shadow-sm md:rounded-2xl md:p-7">

        <div class="mb-6 flex items-start justify-between gap-3">

            <h2 class="text-xl font-bold md:text-2xl">
                Tren Penghasilan Harian
            </h2>

            <span class="rounded-full bg-pink-100 px-3 py-1.5 text-xs font-semibold text-mauvedark">
                Puncak: Sab 18 • Jum 24
            </span>
        </div>

        <!-- Grafik -->
        <div class="overflow-x-auto hide-scrollbar">
            <div class="min-w-[460px]">

                <div class="flex h-44 items-end justify-between gap-1 border-b border-pink-100 px-1">

                    @foreach($dailySales as $sale)
                        <div class="group relative flex h-full flex-1 flex-col items-center justify-end">

                            @if(!empty($sale['highlight']))
                                <span class="absolute z-10 mb-1 rounded-full bg-mauve px-2 py-1 text-[10px] font-bold text-white"
                                      style="bottom: {{ $sale['height'] }}%">
                                    {{ $sale['amount'] }}
                                </span>
                            @endif

                            <div class="chart-bar w-full rounded-t-sm
                                {{ !empty($sale['highlight']) ? 'bg-mauve' : 'bg-[#F4E4E7]' }}"
                                 style="height: {{ $sale['height'] }}%">
                            </div>
                        </div>
                    @endforeach

                </div>

                <!-- Tanggal -->
                <div class="mt-3 flex justify-between gap-1 px-1">
                    @foreach($dailySales as $sale)
                        <span class="flex-1 text-center text-xs
                            {{ !empty($sale['highlight']) ? 'font-bold text-mauve' : 'text-muted' }}">
                            {{ $sale['date'] }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>


    <!-- PENJUALAN PER KATEGORI -->
    <section class="bg-white p-5 shadow-sm md:rounded-2xl md:p-7">

        <div class="mb-5">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold md:text-2xl">
                    Penjualan per Kategori
                </h2>

                <svg class="h-6 w-6 text-muted" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="1.8">
                    <path d="M12 3v18M12 12h9"/>
                    <circle cx="12" cy="12" r="9"/>
                </svg>
            </div>

            <p class="mt-1 text-sm text-muted">
                Komposisi produk terlaris
            </p>
        </div>

        <!-- Progress Bar -->
        <div class="mb-7 flex h-4 w-full overflow-hidden rounded-full bg-pink-100">
            @foreach($categories as $category)
                <div style="width: {{ $category['percentage'] }}%; background-color: {{ $category['color'] }};"
                     title="{{ $category['name'] }}: {{ $category['percentage'] }}%">
                </div>
            @endforeach
        </div>

        <!-- Daftar Kategori -->
        <div class="space-y-6">

            @foreach($categories as $category)
                <div class="flex items-center justify-between gap-3">

                    <div class="flex min-w-0 items-center gap-3">
                        <span class="h-4 w-4 shrink-0 rounded-full"
                              style="background-color: {{ $category['color'] }};">
                        </span>

                        <p class="text-sm font-medium leading-5 md:text-base">
                            {{ $category['name'] }}
                        </p>
                    </div>

                    <div class="shrink-0 text-right">
                        <p class="font-semibold">
                            Rp {{ number_format($category['amount'], 0, ',', '.') }}
                        </p>

                        <p class="mt-1 text-xs text-muted">
                            {{ $category['percentage'] }}% • {{ $category['orders'] }} pesanan
                        </p>
                    </div>

                </div>
            @endforeach

        </div>
    </section>


    <!-- MUTASI FINANSIAL -->
    <section>

        <div class="mb-5 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold md:text-2xl">
                    Mutasi Finansial Terakhir
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Pemasukan pesanan & operasional TAC Floristry
                </p>
            </div>

            <a href="{{ url('/admin/pesanan') }}"
               class="shrink-0 text-sm font-semibold text-mauve hover:underline">
                Lihat Semua
            </a>
        </div>

        <div class="space-y-3">

            @forelse($transactions as $transaction)

                <div class="flex items-center justify-between gap-3 bg-white p-4 shadow-sm md:rounded-xl md:p-5">

                    <div class="flex min-w-0 items-center gap-3">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-sage text-sageDark">

                            @if($transaction['method'] === 'QRIS')
                                <!-- QRIS -->
                                <svg class="h-6 w-6" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24"
                                     stroke-width="1.7">
                                    <rect x="4" y="4" width="6" height="6"/>
                                    <rect x="14" y="4" width="6" height="6"/>
                                    <rect x="4" y="14" width="6" height="6"/>
                                    <path d="M14 14h2v2h-2zm4 0h2v2h-2zm-4 4h2v2h-2zm4 0h2v2h-2z"/>
                                </svg>
                            @else
                                <!-- Transfer Bank -->
                                <svg class="h-6 w-6" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24"
                                     stroke-width="1.7">
                                    <path d="M3 10h18M5 10v9m5-9v9m4-9v9m5-9v9M3 21h18M12 3 3 8h18z"/>
                                </svg>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <h3 class="truncate font-semibold">
                                Order {{ $transaction['order'] }}
                            </h3>

                            <p class="mt-1 text-xs text-muted">
                                {{ $transaction['date'] }}
                            </p>
                        </div>
                    </div>

                    <div class="shrink-0 text-right">
                        <p class="font-bold text-sageDark">
                            +Rp {{ number_format($transaction['amount'], 0, ',', '.') }}
                        </p>

                        <span class="mt-1 inline-block rounded-full bg-sage px-3 py-1 text-[10px] text-sageDark">
                            {{ $transaction['status'] }}
                        </span>
                    </div>

                </div>

            @empty
                <div class="rounded-xl bg-white p-6 text-center text-sm text-muted">
                    Belum ada transaksi.
                </div>
            @endforelse

        </div>
    </section>


    <!-- BATAS ORDER SAMEDAY -->
    <section class="bg-white p-5 shadow-sm md:rounded-2xl">

        <div class="flex items-center justify-between gap-3 bg-pink-50 p-4">

            <div class="flex items-center gap-3">

                <svg class="h-6 w-6 shrink-0 text-mauve"
                     fill="none" stroke="currentColor"
                     viewBox="0 0 24 24" stroke-width="1.8">
                    <path d="M3 7h12v11H3zM15 11h4l3 4v3h-7z"/>
                    <circle cx="7" cy="19" r="2"/>
                    <circle cx="18" cy="19" r="2"/>
                    <path d="M5 4h8M9 2v4"/>
                </svg>

                <div>
                    <h3 class="text-sm font-bold">
                        Batas Order Sameday
                    </h3>

                    <p class="mt-1 text-sm text-muted">
                        Pukul <span x-text="sameDayLimit"></span> WIB
                    </p>
                </div>
            </div>

            <button @click="editTime = !editTime"
                    class="rounded-lg p-2 text-muted hover:bg-pink-100"
                    aria-label="Edit batas order">

                <svg class="h-5 w-5" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="1.8">
                    <path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16z"/>
                </svg>
            </button>
        </div>

        <!-- Form edit waktu -->
        <div x-cloak x-show="editTime"
             x-transition
             class="mt-4 rounded-xl border border-pink-100 p-4">

            <label class="mb-2 block text-sm font-semibold">
                Ubah batas waktu sameday
            </label>

            <input type="time"
                   x-model="sameDayLimit"
                   class="w-full rounded-xl border border-pink-200 px-4 py-3 outline-none focus:border-mauve">

            <button @click="editTime = false"
                    class="mt-3 w-full rounded-xl bg-mauve py-3 text-sm font-semibold text-white">
                Simpan Tampilan
            </button>

            <p class="mt-2 text-xs text-muted">
                Perubahan ini hanya tersimpan sementara di tampilan browser. Hubungkan ke database agar tersimpan permanen.
            </p>
        </div>

    </section>

</main>


<!-- BOTTOM NAVIGATION -->
<nav class="fixed bottom-0 left-0 right-0 z-40 border-t border-pink-100 bg-white/95 backdrop-blur">

    <div class="mx-auto grid max-w-6xl grid-cols-4 px-2 py-3">

        <!-- Beranda -->
        <a href="{{ url('/admin/dashboard') }}"
           class="flex flex-col items-center gap-1 text-mauve">

            <svg class="h-6 w-6" fill="none" stroke="currentColor"
                 viewBox="0 0 24 24" stroke-width="1.8">
                <path d="M3 10h18l-2-6H5zM5 10v10h14V10M9 20v-6h6v6"/>
            </svg>

            <span class="text-xs font-semibold">Beranda</span>
        </a>


        <!-- Produk -->
        <a href="{{ url('/admin/produk') }}"
           class="flex flex-col items-center gap-1 text-muted">

            <svg class="h-6 w-6" fill="none" stroke="currentColor"
                 viewBox="0 0 24 24" stroke-width="1.8">
                <path d="M12 21v-8m0 0C5 13 4 8 4 5c5 0 8 2 8 8zm0 0c0-6 4-9 8-9 0 5-2 9-8 9zM7 21h10"/>
            </svg>

            <span class="text-xs">Produk</span>
        </a>


        <!-- Pelanggan -->
        <a href="{{ route('admin.users.index') }}"
           class="flex flex-col items-center gap-1 text-muted">

            <svg class="h-6 w-6" fill="none" stroke="currentColor"
                 viewBox="0 0 24 24" stroke-width="1.8">
                <circle cx="9" cy="8" r="3"/>
                <path d="M3 20v-2a6 6 0 0 1 12 0v2z"/>
                <path d="M16 5a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 5v1h-4"/>
            </svg>

            <span class="text-xs">Pelanggan</span>
        </a>


        <!-- Pesanan -->
        <a href="{{ route('admin.pesanan.index') }}"
           class="relative flex flex-col items-center gap-1 text-muted">

            <div class="relative">
                <svg class="h-6 w-6" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24" stroke-width="1.8">
                    <path d="M5 8h14l1 13H4zM9 8V5a3 3 0 0 1 6 0v3"/>
                </svg>

                <span class="absolute -right-2 -top-2 flex h-4 w-4 items-center justify-center rounded-full bg-pinkmain text-[9px] font-bold text-white">
                    12
                </span>
            </div>

            <span class="text-xs">Pesanan</span>
        </a>

    </div>
</nav>


<!-- ALPINE DATA -->
<script>
    function dashboardData() {
        return {
            monthOpen: false,
            editTime: false,

            selectedMonth: 'Bulan Ini: Mei 2025',

            months: [
                'Bulan Ini: Mei 2025',
                'April 2025',
                'Maret 2025',
                'Februari 2025',
                'Januari 2025'
            ],

            sameDayLimit: @json($sameDayLimit)
        }
    }
</script>

</body>
</html>
