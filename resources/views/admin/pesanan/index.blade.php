@extends('admin.layouts.app')

@section('title', 'Manajemen Pesanan')

@section('content')
@php
    $allPesanans = collect($pesanans ?? [])->map(function ($pesanan) {
        $payStatLower = strtolower((string) ($pesanan['status_pembayaran'] ?? ''));
        $orderStatLower = strtolower((string) ($pesanan['status'] ?? ''));
        $isVerified = str_contains($payStatLower, 'terverifikasi') || str_contains($payStatLower, 'lunas');
        $isRejected = str_contains($payStatLower, 'tolak') || str_contains($orderStatLower, 'batal');
        $isDone = str_contains($orderStatLower, 'selesai');

        if ($isRejected) {
            $filterGroup = 'rejected';
            $priority = 4;
        } elseif ($isDone) {
            $filterGroup = 'done';
            $priority = 3;
        } elseif ($isVerified) {
            $filterGroup = 'in_progress';
            $priority = 2;
        } else {
            $filterGroup = 'pending';
            $priority = 1;
        }

        $pesanan['_isVerified'] = $isVerified;
        $pesanan['_isRejected'] = $isRejected;
        $pesanan['_isDone'] = $isDone;
        $pesanan['_filterGroup'] = $filterGroup;
        $pesanan['_isUnfinished'] = in_array($filterGroup, ['pending', 'in_progress'], true);
        $pesanan['_priority'] = $priority;

        return $pesanan;
    })->sortBy(fn ($p) => sprintf('%d-%010d', $p['_priority'], 9999999999 - (int) ($p['id_pesanan'] ?? 0)))->values();

    $countAll = $allPesanans->count();
    $countUnfinished = $allPesanans->where('_isUnfinished', true)->count();
    $countPending = $allPesanans->where('_filterGroup', 'pending')->count();
    $countInProgress = $allPesanans->where('_filterGroup', 'in_progress')->count();
    $countDone = $allPesanans->where('_filterGroup', 'done')->count();
    $countRejected = $allPesanans->where('_filterGroup', 'rejected')->count();
@endphp

    <div class="mx-auto max-w-3xl space-y-5">
    <!-- HEADING -->
    <section class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-mauve">Pesanan Admin</p>
            <h1 class="mt-1 font-serif text-3xl font-bold leading-tight text-ink md:text-4xl">
                Manajemen Pesanan Buket
            </h1>
            <p class="mt-1 text-sm text-muted md:text-base">
                Kelola dan perbarui status pesanan pelanggan secara realtime. Pesanan yang belum selesai selalu ditampilkan di atas.
            </p>
        </div>

        <div class="inline-flex w-fit items-center gap-2 rounded-full border border-pink-100 bg-white px-4 py-2.5 text-xs font-semibold text-mauve shadow-sm">
            <span>Belum Selesai:</span>
            <span class="rounded-full bg-mauve px-2.5 py-0.5 font-bold text-white">{{ $countUnfinished }}</span>
            <span class="text-muted">/ {{ $countAll }}</span>
        </div>
    </section>

    <!-- PENCARIAN -->
    <section>
        <div class="relative">
            <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <circle cx="11" cy="11" r="7"/>
                <path stroke-linecap="round" d="m20 20-3.5-3.5"/>
            </svg>
            <input type="text"
                   id="searchOrder"
                   placeholder="Cari no. pesanan, nama pemesan, atau produk..."
                   class="w-full rounded-full border border-pink-100 bg-white py-3.5 pl-12 pr-5 text-sm shadow-sm outline-none transition focus:border-mauve">
        </div>
    </section>

    <!-- FILTER STATUS PESANAN -->
    <section class="flex gap-2 overflow-x-auto pb-1 hide-scrollbar" id="orderFilterBar">
        <button type="button"
                data-filter="unfinished"
                class="order-filter-btn shrink-0 rounded-full px-4 py-2 text-xs font-semibold transition {{ $countUnfinished > 0 ? 'bg-mauve text-white shadow-sm' : 'bg-pinksoft/80 text-ink hover:bg-pink-100' }}">
            Belum Dibuat / Aktif ({{ $countUnfinished }})
        </button>
        <button type="button"
                data-filter="all"
                class="order-filter-btn shrink-0 rounded-full px-4 py-2 text-xs font-semibold transition {{ $countUnfinished === 0 ? 'bg-mauve text-white shadow-sm' : 'bg-pinksoft/80 text-ink hover:bg-pink-100' }}">
            Semua ({{ $countAll }})
        </button>
        <button type="button"
                data-filter="pending"
                class="order-filter-btn shrink-0 rounded-full bg-pinksoft/80 px-4 py-2 text-xs font-semibold text-ink transition hover:bg-pink-100">
            Perlu Verifikasi ({{ $countPending }})
        </button>
        <button type="button"
                data-filter="in_progress"
                class="order-filter-btn shrink-0 rounded-full bg-pinksoft/80 px-4 py-2 text-xs font-semibold text-ink transition hover:bg-pink-100">
            Sedang Dibuat ({{ $countInProgress }})
        </button>
        <button type="button"
                data-filter="done"
                class="order-filter-btn shrink-0 rounded-full bg-pinksoft/80 px-4 py-2 text-xs font-semibold text-ink transition hover:bg-pink-100">
            Selesai ({{ $countDone }})
        </button>
        <button type="button"
                data-filter="rejected"
                class="order-filter-btn shrink-0 rounded-full bg-pinksoft/80 px-4 py-2 text-xs font-semibold text-ink transition hover:bg-pink-100">
            Dibatalkan ({{ $countRejected }})
        </button>
    </section>

    <!-- INFO BANNER -->
    <section class="rounded-[24px] border border-pink-100 bg-pinksoft/70 p-5 text-sm leading-6 text-ink">
        <p class="font-semibold text-mauve">Pesanan Pelanggan</p>
        <p class="mt-1 text-xs text-muted sm:text-sm">
            Hanya menampilkan pesanan yang sudah selesai mengirim bukti pembayaran. Gunakan filter di atas agar pesanan yang belum dibuat tidak tertimbun.
        </p>
    </section>

    <!-- DAFTAR PESANAN -->
    <section class="space-y-5" id="orderListContainer">
        @forelse($allPesanans as $pesanan)
            <article class="order-card rounded-[26px] border border-pink-100 bg-white p-5 shadow-sm transition hover:shadow-md md:p-6"
                     data-group="{{ $pesanan['_filterGroup'] }}"
                     data-unfinished="{{ $pesanan['_isUnfinished'] ? '1' : '0' }}">

                <!-- TOP BAR -->
                <div class="mb-5 flex flex-wrap items-start justify-between gap-3 border-b border-pink-50 pb-4">
                    <div>
                        <p class="text-sm font-bold tracking-wide text-mauve">
                            #{{ $pesanan['kode'] }}
                        </p>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $pesanan['_isDone'] ? 'bg-sage text-sageDark' : ($pesanan['_isRejected'] ? 'bg-red-50 text-red-600' : 'bg-pinksoft text-mauve') }}">
                                {{ $pesanan['status'] }}
                            </span>
                            @if(!empty($pesanan['tanggal']))
                                <span class="text-xs text-muted">{{ $pesanan['tanggal'] }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="text-right">
                        <p class="font-serif text-xl font-bold text-ink md:text-2xl">
                            Rp {{ number_format($pesanan['harga'] ?? 0, 0, ',', '.') }}
                        </p>
                        <span class="mt-1.5 inline-block rounded-full px-3 py-1 text-[11px] font-semibold {{ $pesanan['_isVerified'] ? 'bg-sage text-sageDark' : ($pesanan['_isRejected'] ? 'bg-red-50 text-red-600' : 'bg-pink-100 text-mauvedark') }}">
                            {{ $pesanan['_isVerified'] ? '✓ ' : '• ' }}{{ $pesanan['status_pembayaran'] }}
                        </span>
                    </div>
                </div>

                <!-- PELANGGAN -->
                <div class="mb-5 flex items-center gap-3 rounded-2xl bg-blush px-4 py-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-pink-100 text-sm font-bold text-mauve">
                        {{ strtoupper(substr($pesanan['pelanggan'] ?? 'P', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-ink">{{ $pesanan['pelanggan'] }}</p>
                        <p class="text-xs text-muted">{{ $pesanan['telepon'] }}</p>
                    </div>
                </div>

                <!-- PRODUK -->
                <div class="mb-5 flex items-start gap-3 sm:items-center sm:gap-4">
                    @if(!empty($pesanan['gambar']))
                        <img class="h-16 w-16 shrink-0 rounded-2xl bg-pinksoft object-cover sm:h-20 sm:w-20"
                             src="{{ asset($pesanan['gambar']) }}"
                             alt="{{ $pesanan['produk'] }}"
                             onerror="this.style.display='none'">
                    @endif

                    <div class="min-w-0">
                        <h3 class="font-serif text-base font-bold text-ink md:text-lg">{{ $pesanan['produk'] }}</h3>
                        <p class="mt-1 text-xs leading-5 text-muted sm:text-sm">{{ $pesanan['deskripsi'] }}</p>

                        @if(!empty($pesanan['rincian_item']))
                            <div class="mt-2 flex flex-wrap gap-1.5">
                                @foreach($pesanan['rincian_item'] as $rincian)
                                    <span class="inline-block rounded-full bg-pinksoft px-2.5 py-0.5 text-[11px] font-semibold text-mauve">
                                        {{ $rincian }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- KARTU UCAPAN (TERPISAH DARI DETAIL PRODUK) -->
                @if(!empty($pesanan['kartu']))
                    <div class="mb-5 rounded-2xl border border-pink-100 bg-blush/80 p-4 text-xs text-muted">
                        <span class="font-semibold text-mauve">✉ {{ $pesanan['jenis_kartu'] ?? 'Kartu Ucapan' }}</span>
                        <p class="mt-1.5 whitespace-pre-line font-serif text-sm italic text-ink">“{{ $pesanan['kartu'] }}”</p>
                    </div>
                @endif

                <!-- AKSI -->
                <div class="flex flex-col gap-2.5 sm:flex-row">
                    <a href="{{ route('admin.pesanan.verifikasi', $pesanan['kode']) }}"
                       class="flex-1 rounded-full bg-pinksoft px-5 py-3 text-center text-xs font-semibold text-mauve transition hover:bg-pink-100 sm:text-sm">
                        Detail Pesanan
                    </a>

                    @if(!$pesanan['_isVerified'] && !$pesanan['_isRejected'])
                        <a href="{{ route('admin.pesanan.verifikasi', $pesanan['kode']) }}"
                           class="flex-1 rounded-full bg-mauve px-5 py-3 text-center text-xs font-semibold text-white shadow-sm transition hover:bg-mauvedark sm:text-sm">
                            Konfirmasi Pembayaran
                        </a>
                    @elseif($pesanan['_isVerified'] && !$pesanan['_isDone'])
                        <form action="{{ route('admin.pesanan.selesai', $pesanan['kode']) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit"
                                    class="w-full rounded-full bg-[#4E614B] px-5 py-3 text-center text-xs font-semibold text-white shadow-sm transition hover:bg-[#3f503c] sm:text-sm">
                                Tandai Selesai
                            </button>
                        </form>
                    @else
                        <a href="{{ route('admin.pesanan.verifikasi', $pesanan['kode']) }}"
                           class="flex-1 rounded-full bg-sage px-5 py-3 text-center text-xs font-semibold text-sageDark transition hover:opacity-90 sm:text-sm">
                            {{ $pesanan['_isRejected'] ? 'Lihat Status (Ditolak)' : 'Lihat Verifikasi' }}
                        </a>
                    @endif
                </div>
            </article>
        @empty
            <div class="rounded-[24px] border border-pink-100 bg-white p-10 text-center shadow-sm">
                <p class="font-serif text-lg font-semibold text-ink">Belum ada pesanan pelanggan</p>
                <p class="mt-1 text-sm text-muted">Pesanan yang sudah mengirim bukti pembayaran akan ditampilkan di sini.</p>
            </div>
        @endforelse

        <div id="orderFilterEmpty" class="hidden rounded-[24px] border border-pink-100 bg-white p-10 text-center shadow-sm">
            <p class="font-serif text-lg font-semibold text-ink">Tidak ada pesanan pada filter ini</p>
            <p class="mt-1 text-sm text-muted">Coba pilih tab filter status lain atau ubah kata kunci pencarian.</p>
        </div>
    </section>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const searchInput = document.getElementById('searchOrder');
        const filterButtons = document.querySelectorAll('.order-filter-btn');
        const cards = document.querySelectorAll('.order-card');
        const emptyBox = document.getElementById('orderFilterEmpty');

        let activeFilter = @json($countUnfinished > 0 ? 'unfinished' : 'all');

        function applyOrderFilter() {
            const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let visibleCount = 0;

            cards.forEach(card => {
                const group = card.dataset.group || '';
                const isUnfinished = card.dataset.unfinished === '1';

                let matchFilter = true;
                if (activeFilter === 'unfinished') {
                    matchFilter = isUnfinished;
                } else if (activeFilter !== 'all') {
                    matchFilter = group === activeFilter;
                }

                const matchSearch = keyword === '' || card.innerText.toLowerCase().includes(keyword);
                const visible = matchFilter && matchSearch;

                card.style.display = visible ? '' : 'none';
                if (visible) visibleCount++;
            });

            if (emptyBox && cards.length > 0) {
                emptyBox.classList.toggle('hidden', visibleCount > 0);
            }
        }

        filterButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                activeFilter = this.dataset.filter || 'all';
                filterButtons.forEach(b => {
                    const isActive = b === this;
                    b.classList.toggle('bg-mauve', isActive);
                    b.classList.toggle('text-white', isActive);
                    b.classList.toggle('shadow-sm', isActive);
                    b.classList.toggle('bg-pinksoft/80', !isActive);
                    b.classList.toggle('text-ink', !isActive);
                });
                applyOrderFilter();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyOrderFilter);
        }

        applyOrderFilter();
    })();
</script>
@endpush
