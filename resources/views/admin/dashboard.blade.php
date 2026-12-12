@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
@php
    $dailySales = $dailySales ?? [];
    $categories = $categories ?? [];
    $transactions = $transactions ?? [];
    $grossSales = $grossSales ?? 0;
    $totalCustomers = $totalCustomers ?? 0;
    $totalProductsSold = $totalProductsSold ?? 0;
    $sameDayLimit = $sameDayLimit ?? '14:00';
    $peakLabel = $peakLabel ?? 'Belum ada penjualan';
    $monthOptions = $monthOptions ?? [
        ['value' => 'all', 'label' => 'Semua Periode'],
    ];
    $selectedMonthKey = $selectedMonthKey ?? 'all';
    $selectedMonthLabel = $selectedMonthLabel ?? 'Semua Periode';
@endphp

    <!-- FILTER BULAN & HEADING -->
    <section class="space-y-4">

        <div class="relative w-full sm:w-fit" id="monthFilterWrap">

            <button type="button"
                    id="monthFilterBtn"
                    aria-expanded="false"
                    class="flex w-full items-center justify-between gap-3 rounded-full border border-pink-100 bg-white px-4 py-2.5 shadow-sm transition hover:border-mauve sm:w-auto sm:min-w-56">

                <svg class="h-5 w-5 shrink-0 text-mauve" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="1.8">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M16 3v4M8 3v4M3 10h18"/>
                </svg>

                <span class="truncate text-center text-sm font-semibold text-ink">
                    {{ $selectedMonthLabel }}
                </span>

                <svg id="monthFilterChevron" class="h-5 w-5 shrink-0 text-muted transition-transform" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path d="m6 9 6 6 6-6" stroke-width="2"
                          stroke-linecap="round"/>
                </svg>
            </button>

            <div id="monthFilterMenu"
                 class="hidden absolute left-0 top-full z-30 mt-2 w-full max-w-[calc(100vw-2rem)] rounded-2xl border border-pink-100 bg-white p-2 shadow-xl sm:w-64">

                <div class="max-h-64 space-y-0.5 overflow-y-auto">
                    @foreach($monthOptions as $monthOption)
                        <a href="{{ route('admin.dashboard', ['bulan' => $monthOption['value']]) }}"
                           class="block w-full rounded-xl px-3 py-2 text-left text-sm transition {{ $selectedMonthKey === $monthOption['value'] ? 'bg-pinksoft font-semibold text-mauve' : 'text-ink hover:bg-pink-50' }}">
                            {{ $monthOption['label'] }}
                        </a>
                    @endforeach
                </div>

                <form action="{{ route('admin.dashboard') }}" method="GET" class="mt-2 border-t border-pink-100 pt-2">
                    <label for="customMonthPicker" class="mb-1 block px-1 text-[11px] font-semibold text-muted">
                        Pilih Bulan &amp; Tahun Lain
                    </label>
                    <div class="flex items-center gap-1.5">
                        <input type="month"
                               id="customMonthPicker"
                               name="bulan"
                               value="{{ $selectedMonthKey !== 'all' ? $selectedMonthKey : date('Y-m') }}"
                               class="w-full rounded-xl border border-pink-100 bg-blush px-2.5 py-1.5 text-xs font-semibold text-ink outline-none focus:border-mauve"
                               required>
                        <button type="submit"
                                class="shrink-0 rounded-xl bg-mauve px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-mauvedark">
                            Pilih
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div>
            <h1 class="font-serif text-2xl font-bold leading-tight text-ink sm:text-3xl md:text-4xl">
                Laporan Penjualan Toko
            </h1>

            <p class="mt-1 max-w-xl text-xs leading-5 text-muted sm:text-sm sm:leading-6 md:text-base">
                Pantau omzet terverifikasi, performa kategori, dan mutasi transaksi TAC Floristry Anda secara real-time.
            </p>
        </div>
    </section>

    <!-- KARTU OMZET -->
    <section>
        <div class="flex items-center justify-between gap-3 rounded-[22px] border border-pink-100 bg-gradient-to-r from-white via-pink-50 to-[#F5D7DE] p-4 shadow-sm sm:gap-4 sm:rounded-[28px] sm:p-7 md:p-9">

            <div class="min-w-0">
                <p class="text-[10px] font-semibold tracking-wider text-[#69565C] sm:text-xs md:text-sm">
                    GROSS PENJUALAN TAC FLORISTRY
                </p>

                <h2 class="mt-1.5 break-words font-serif text-2xl font-bold text-ink sm:mt-3 sm:text-3xl md:text-4xl">
                    Rp {{ number_format($grossSales, 0, ',', '.') }}
                </h2>
            </div>

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#EBCBD3] text-mauve sm:h-14 sm:w-14">
                <svg class="h-5 w-5 sm:h-7 sm:w-7" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24" stroke-width="1.8">
                    <rect x="3" y="6" width="18" height="13" rx="2"/>
                    <circle cx="12" cy="12.5" r="3"/>
                    <path d="M6 9h1m10 7h1M7 4h14"/>
                </svg>
            </div>
        </div>
    </section>

    <!-- RINGKASAN TOKO (PELANGGAN & PRODUK) -->
    <section class="grid grid-cols-2 gap-3 sm:gap-4">
        <a href="{{ route('admin.users.index') }}"
           class="group flex items-start justify-between gap-2 rounded-[20px] border border-pink-100 bg-white p-3.5 shadow-sm transition hover:border-pink-200 hover:shadow-md sm:items-center sm:gap-4 sm:rounded-[24px] sm:p-6">
            <div class="min-w-0">
                <p class="text-[10px] font-semibold leading-tight tracking-wider text-muted sm:text-xs">TOTAL PELANGGAN</p>
                <h2 class="mt-1.5 font-serif text-2xl font-bold text-mauve sm:mt-2 sm:text-3xl">
                    {{ number_format($totalCustomers, 0, ',', '.') }}
                </h2>
                <p class="mt-1 text-[11px] leading-snug text-muted sm:text-xs">Pelanggan terdaftar di TAC Floristry</p>
            </div>
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-pinksoft text-mauve transition group-hover:bg-mauve group-hover:text-white sm:h-12 sm:w-12">
                <svg class="h-4 w-4 sm:h-6 sm:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <circle cx="9" cy="8" r="3"/>
                    <path d="M3 20v-2a6 6 0 0 1 12 0v2z"/>
                    <path d="M16 5a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 5v1h-4"/>
                </svg>
            </div>
        </a>

        <a href="{{ route('admin.pesanan.index') }}"
           class="group flex items-start justify-between gap-2 rounded-[20px] border border-pink-100 bg-white p-3.5 shadow-sm transition hover:border-pink-200 hover:shadow-md sm:items-center sm:gap-4 sm:rounded-[24px] sm:p-6">
            <div class="min-w-0">
                <p class="text-[10px] font-semibold leading-tight tracking-wider text-muted sm:text-xs">TOTAL PRODUK TERJUAL</p>
                <h2 class="mt-1.5 font-serif text-2xl font-bold text-mauve sm:mt-2 sm:text-3xl">
                    {{ number_format($totalProductsSold, 0, ',', '.') }}
                </h2>
                <p class="mt-1 text-[11px] leading-snug text-muted sm:text-xs">Buket terjual dari pesanan terverifikasi</p>
            </div>
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-pinksoft text-mauve transition group-hover:bg-mauve group-hover:text-white sm:h-12 sm:w-12">
                <svg class="h-4 w-4 sm:h-6 sm:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path d="M5 8h14l1 13H4zM9 8V5a3 3 0 0 1 6 0v3"/>
                </svg>
            </div>
        </a>
    </section>

    <!-- GRAFIK PENGHASILAN HARIAN -->
    <section class="rounded-[24px] border border-pink-100 bg-white p-5 shadow-sm md:p-7">

        <div class="mb-6 flex flex-wrap items-start justify-between gap-2.5">
            <h2 class="font-serif text-xl font-bold md:text-2xl">
                Tren Penghasilan Harian
            </h2>

            <span class="rounded-full bg-pink-100 px-3 py-1.5 text-xs font-semibold text-mauvedark">
                {{ $peakLabel }}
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
                                 style="height: {{ $sale['height'] }}%"
                                 title="Tanggal {{ $sale['date'] }}: {{ $sale['amount'] }}">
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
    <section class="rounded-[24px] border border-pink-100 bg-white p-5 shadow-sm md:p-7">

        <div class="mb-5">
            <div class="flex items-center justify-between">
                <h2 class="font-serif text-xl font-bold md:text-2xl">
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
                Komposisi produk terlaris dari pesanan terverifikasi
            </p>
        </div>

        @if(count($categories) > 0)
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
        @else
            <div class="rounded-2xl bg-blush p-6 text-center text-sm text-muted">
                Belum ada data penjualan kategori pada periode ini. Verifikasi pesanan pelanggan terlebih dahulu.
            </div>
        @endif
    </section>

    <!-- MUTASI FINANSIAL -->
    <section>

        <div class="mb-5 flex items-center justify-between gap-3">
            <div>
                <h2 class="font-serif text-xl font-bold md:text-2xl">
                    Mutasi Finansial Terakhir
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Pemasukan pesanan terverifikasi TAC Floristry
                </p>
            </div>

            <a href="{{ route('admin.pesanan.index') }}"
               class="shrink-0 text-sm font-semibold text-mauve hover:underline">
                Lihat Semua
            </a>
        </div>

        <div class="space-y-3">

            @forelse($transactions as $transaction)

                <div class="flex items-center justify-between gap-3 rounded-2xl border border-pink-100 bg-white p-4 shadow-sm md:p-5">

                    <div class="flex min-w-0 items-center gap-3">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-sage text-sageDark">
                            @if(str_contains(strtolower($transaction['method']), 'qris') || str_contains(strtolower($transaction['method']), 'dana') || str_contains(strtolower($transaction['method']), 'shopee'))
                                <svg class="h-6 w-6" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24"
                                     stroke-width="1.7">
                                    <rect x="4" y="4" width="6" height="6"/>
                                    <rect x="14" y="4" width="6" height="6"/>
                                    <rect x="4" y="14" width="6" height="6"/>
                                    <path d="M14 14h2v2h-2zm4 0h2v2h-2zm-4 4h2v2h-2zm4 0h2v2h-2z"/>
                                </svg>
                            @else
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

                        <span class="mt-1 inline-block rounded-full bg-sage px-3 py-1 text-[10px] font-semibold text-sageDark">
                            {{ $transaction['status'] }}
                        </span>
                    </div>

                </div>

            @empty
                <div class="rounded-2xl border border-pink-100 bg-white p-6 text-center text-sm text-muted">
                    Belum ada transaksi terverifikasi pada periode ini.
                </div>
            @endforelse

        </div>
    </section>

    <!-- BATAS ORDER SAMEDAY -->
    <section class="rounded-[24px] border border-pink-100 bg-white p-5 shadow-sm">

        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-pink-50 p-4 sm:flex-nowrap">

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
                        Pukul <span id="samedayLimitDisplay" class="font-semibold text-mauve">{{ $sameDayLimit }}</span> WIB
                    </p>
                </div>
            </div>

            <button type="button"
                    id="samedayEditBtn"
                    class="inline-flex items-center gap-1.5 rounded-full bg-white px-3.5 py-2 text-xs font-semibold text-mauve shadow-sm transition hover:bg-pink-100"
                    aria-label="Edit batas order">
                <svg class="h-4 w-4" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="1.8">
                    <path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16z"/>
                </svg>
                <span>Edit</span>
            </button>
        </div>

        <!-- Form edit waktu (tersimpan permanen) -->
        <form action="{{ route('admin.dashboard.sameday') }}"
              method="POST"
              id="samedayForm"
              class="mt-4 hidden rounded-2xl border border-pink-100 bg-blush/50 p-4">
            @csrf
            <input type="hidden" name="bulan" value="{{ $selectedMonthKey }}">

            <label for="same_day_limit" class="mb-2 block text-sm font-semibold text-ink">
                Ubah batas waktu order sameday (WIB)
            </label>

            <input type="time"
                   id="same_day_limit"
                   name="same_day_limit"
                   value="{{ $sameDayLimit }}"
                   class="w-full rounded-xl border border-pink-200 bg-white px-4 py-3 text-sm font-semibold text-ink outline-none focus:border-mauve"
                   required>

            <div class="mt-3 flex gap-2.5">
                <button type="button"
                        id="samedayCancelBtn"
                        class="rounded-full bg-pinksoft px-5 py-3 text-xs font-semibold text-mauve transition hover:bg-pink-100">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 rounded-full bg-mauve py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-mauvedark sm:text-sm">
                    Simpan Batas Waktu
                </button>
            </div>
        </form>

    </section>
@endsection

@push('scripts')
<script>
    (function () {
        // Dropdown Filter Bulan (tanpa ketergantungan CDN)
        const monthWrap = document.getElementById('monthFilterWrap');
        const monthBtn = document.getElementById('monthFilterBtn');
        const monthMenu = document.getElementById('monthFilterMenu');
        const monthChevron = document.getElementById('monthFilterChevron');

        if (monthBtn && monthMenu) {
            monthBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isHidden = monthMenu.classList.contains('hidden');
                monthMenu.classList.toggle('hidden', !isHidden);
                monthBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                if (monthChevron) {
                    monthChevron.style.transform = isHidden ? 'rotate(180deg)' : '';
                }
            });

            document.addEventListener('click', function (e) {
                if (monthWrap && !monthWrap.contains(e.target)) {
                    monthMenu.classList.add('hidden');
                    monthBtn.setAttribute('aria-expanded', 'false');
                    if (monthChevron) monthChevron.style.transform = '';
                }
            });
        }

        // Toggle & Preview Edit Batas Order Sameday
        const editBtn = document.getElementById('samedayEditBtn');
        const cancelBtn = document.getElementById('samedayCancelBtn');
        const samedayForm = document.getElementById('samedayForm');
        const timeInput = document.getElementById('same_day_limit');
        const limitDisplay = document.getElementById('samedayLimitDisplay');
        const originalTime = timeInput ? timeInput.value : '';

        if (editBtn && samedayForm) {
            editBtn.addEventListener('click', function () {
                samedayForm.classList.toggle('hidden');
                if (!samedayForm.classList.contains('hidden') && timeInput) {
                    timeInput.focus();
                }
            });
        }

        if (cancelBtn && samedayForm) {
            cancelBtn.addEventListener('click', function () {
                samedayForm.classList.add('hidden');
                if (timeInput) timeInput.value = originalTime;
                if (limitDisplay) limitDisplay.textContent = originalTime;
            });
        }

        if (timeInput && limitDisplay) {
            timeInput.addEventListener('input', function () {
                if (this.value) {
                    limitDisplay.textContent = this.value;
                }
            });
        }
    })();
</script>
@endpush
