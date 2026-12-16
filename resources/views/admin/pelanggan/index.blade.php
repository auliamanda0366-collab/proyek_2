@extends('admin.layouts.app')

@section('title', 'Daftar Pelanggan')

@section('content')
@php
    $filter = $filter ?? request('filter', 'semua');
    $sort = $sort ?? request('sort', 'nama_asc');
    $sortLabels = [
        'nama_asc' => 'Nama A–Z',
        'nama_desc' => 'Nama Z–A',
        'order_terbanyak' => 'Pesanan Terbanyak',
        'belanja_tertinggi' => 'Total Belanja Tertinggi',
        'terbaru' => 'Terbaru Daftar',
    ];
    $filterLabels = [
        'semua' => 'Semua Pelanggan',
        'pernah_order' => 'Pernah Order',
        'aktif' => 'Pesanan Diproses',
    ];
@endphp

    <div class="mx-auto max-w-3xl space-y-5" x-data="{ filterOpen: false }">

        <!-- HEADING -->
        <section class="flex flex-wrap items-end justify-between gap-2">
            <h1 class="font-serif text-3xl font-bold leading-tight text-ink md:text-4xl">
                Daftar Pelanggan
            </h1>
            <span class="rounded-full bg-pinksoft px-3 py-1 text-xs font-semibold text-mauve">
                {{ $sortLabels[$sort] ?? 'Nama A–Z' }}
                @if($filter !== 'semua')
                    • {{ $filterLabels[$filter] ?? '' }}
                @endif
            </span>
        </section>

        <!-- SEARCH & FILTER / SORTIR -->
        <section>
            <form action="{{ route('admin.users.index') }}" method="GET" class="flex items-center gap-3">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <input type="hidden" name="sort" value="{{ $sort }}">

                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-muted"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" d="m20 20-3.5-3.5"/>
                    </svg>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama pelanggan"
                           class="w-full rounded-full border border-pink-100/80 bg-white py-3.5 pl-12 pr-5 text-sm text-ink placeholder:text-muted shadow-sm outline-none transition focus:border-mauve">
                </div>

                <!-- Tombol Sortir & Filter -->
                <div class="relative" @click.outside="filterOpen = false">
                    <button type="button"
                            @click="filterOpen = !filterOpen"
                            aria-label="Sortir dan filter pelanggan"
                            class="flex h-12 w-12 items-center justify-center rounded-full border border-pink-100/80 bg-white text-ink shadow-sm transition hover:border-mauve hover:text-mauve"
                            :class="filterOpen ? 'border-mauve text-mauve bg-pinksoft/40' : ''">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" d="M4 6h16M7 12h10M10 18h4"/>
                        </svg>
                    </button>

                    <div x-cloak x-show="filterOpen" x-transition
                         class="absolute right-0 top-full z-30 mt-2 w-60 max-w-[calc(100vw-2rem)] rounded-2xl border border-pink-100 bg-white p-2.5 shadow-xl">
                        <p class="px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-muted">Urutkan (Sortir)</p>
                        @foreach($sortLabels as $key => $label)
                            <a href="{{ route('admin.users.index', ['search' => request('search'), 'filter' => $filter, 'sort' => $key]) }}"
                               class="block rounded-xl px-3 py-2 text-xs font-semibold transition {{ $sort === $key ? 'bg-pinksoft text-mauve' : 'text-ink hover:bg-blush' }}">
                                {{ $label }}
                            </a>
                        @endforeach

                        <div class="my-2 border-t border-pink-100"></div>

                        <p class="px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-muted">Filter Pelanggan</p>
                        @foreach($filterLabels as $key => $label)
                            <a href="{{ route('admin.users.index', ['search' => request('search'), 'filter' => $key, 'sort' => $sort]) }}"
                               class="block rounded-xl px-3 py-2 text-xs font-semibold transition {{ $filter === $key ? 'bg-pinksoft text-mauve' : 'text-ink hover:bg-blush' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </form>
        </section>

        <!-- DAFTAR KARTU PELANGGAN -->
        <section class="space-y-5">
            @forelse($users as $user)
                @php
                    $displayName = $user->nama ?? $user->name ?? 'Pelanggan';
                    $displayId = $user->id_pelanggan ?? $user->id;
                    $phoneRaw = $user->no_hp ?? $user->phone ?? '';
                    $phoneDigits = preg_replace('/\D+/', '', $phoneRaw);
                    if (str_starts_with($phoneDigits, '0')) {
                        $phoneWa = '62' . substr($phoneDigits, 1);
                    } else {
                        $phoneWa = $phoneDigits;
                    }
                    $location = $user->alamat ?: ($user->email ?: '-');

                    $orders = $user->pesanan ?? collect();
                    $totalOrders = $orders->count();
                    $completedOrders = $orders->filter(fn ($p) => strtolower((string) ($p->status_pesanan ?? '')) === 'selesai')->count();

                    $totalBelanja = $orders->sum(function ($p) {
                        if ($p->pembayaran && $p->pembayaran->jumlah_pembayaran) {
                            return (float) $p->pembayaran->jumlah_pembayaran;
                        }
                        return (float) ($p->detailPesanan?->sum('subtotal') ?? 0);
                    });

                    $activeOrder = $orders->first(function ($p) {
                        $status = strtolower((string) ($p->status_pesanan ?? ''));
                        return $status !== '' && !in_array($status, ['selesai', 'dibatalkan'], true);
                    });

                    $activeTotal = 0;
                    $activeSummary = '';
                    if ($activeOrder) {
                        $activeTotal = ($activeOrder->pembayaran && $activeOrder->pembayaran->jumlah_pembayaran)
                            ? (float) $activeOrder->pembayaran->jumlah_pembayaran
                            : (float) ($activeOrder->detailPesanan?->sum('subtotal') ?? 0);

                        $produkNames = ($activeOrder->detailPesanan ?? collect())
                            ->map(fn ($d) => $d->produk?->nama_produk)
                            ->filter()
                            ->values();

                        $activeSummary = $produkNames->isNotEmpty()
                            ? $produkNames->implode(' + ')
                            : ($activeOrder->catatan_custom ?: 'Pesanan Buket Custom');
                    }

                    $avatarBg = $loop->index % 3 === 2 ? 'bg-[#E6DFD8]' : 'bg-sage';
                @endphp

                <article class="rounded-[28px] border border-pink-100/80 bg-white p-5 shadow-sm transition hover:shadow-md">

                    <!-- PROFIL PELANGGAN -->
                    <div class="flex items-start gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-full {{ $avatarBg }} font-serif text-xl font-bold text-ink">
                            @if(!empty($user->foto_profil))
                                <img src="{{ str_starts_with($user->foto_profil, 'http') ? $user->foto_profil : asset($user->foto_profil) }}"
                                     alt="{{ $displayName }}"
                                     class="h-full w-full object-cover"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <span style="display:none" class="h-full w-full items-center justify-center">{{ strtoupper(substr($displayName, 0, 1)) }}</span>
                            @else
                                <span>{{ strtoupper(substr($displayName, 0, 1)) }}</span>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <h2 class="text-base font-bold text-ink">{{ $displayName }}</h2>

                            <span class="mt-1 inline-block rounded-full bg-sage px-3 py-0.5 text-xs font-semibold text-sageDark">
                                Pelanggan
                            </span>

                            <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
                                <span>{{ $phoneRaw ?: '-' }}</span>
                                <span>•</span>
                                <span class="inline-flex items-center gap-1">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10z"/>
                                        <circle cx="12" cy="11" r="2"/>
                                    </svg>
                                    <span class="truncate">{{ $location }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- RIWAYAT ORDER & TOTAL BELANJA -->
                    <div class="mt-4 grid grid-cols-1 gap-3 rounded-2xl bg-pinksoft/70 p-4 sm:grid-cols-2">
                        <div class="min-w-0">
                            <p class="text-xs text-muted">Riwayat Order</p>
                            <p class="mt-1 break-words text-sm font-bold text-ink sm:text-base">
                                {{ $totalOrders }} Pesanan{{ $totalOrders > 0 && $completedOrders === $totalOrders ? ' Selesai' : '' }}
                            </p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-muted">{{ $loop->index % 2 === 1 ? 'Akumulasi Belanja' : 'Total Belanja' }}</p>
                            <p class="mt-1 break-words text-sm font-bold text-mauve sm:text-base">
                                Rp {{ number_format($totalBelanja, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <!-- PESANAN SEDANG DIPROSES (JIKA ADA) -->
                    @if($activeOrder)
                        <div class="mt-3 rounded-2xl bg-pinksoft/70 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-1.5 text-xs">
                                <span class="font-semibold text-mauve">Pesanan Sedang Diproses</span>
                                <span class="font-mono text-[11px] text-muted">#BLM-{{ str_pad((string) $activeOrder->id_pesanan, 6, '0', STR_PAD_LEFT) }}</span>
                            </div>

                            <p class="mt-1.5 text-sm font-semibold leading-5 text-ink">
                                {{ $activeSummary }}
                            </p>

                            <div class="mt-3 flex items-center justify-between gap-2">
                                <span class="text-xs text-muted">Nilai Transaksi</span>
                                <span class="text-base font-bold text-ink">
                                    Rp {{ number_format($activeTotal, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    @endif

                    <!-- TOMBOL CHAT WHATSAPP -->
                    <div class="mt-4">
                        @if($phoneWa)
                            <a href="https://wa.me/{{ $phoneWa }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="flex w-full items-center justify-center gap-2 rounded-full bg-[#4E614B] py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#3f503c]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a8.5 8.5 0 0 1-12.5 7.5L3 21l1.5-5A8.5 8.5 0 1 1 21 12z"/>
                                    <path stroke-linecap="round" d="M8 10h8M8 14h5"/>
                                </svg>
                                Chat WhatsApp
                            </a>
                        @else
                            <span class="flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-full bg-[#4E614B]/50 py-3.5 text-sm font-semibold text-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a8.5 8.5 0 0 1-12.5 7.5L3 21l1.5-5A8.5 8.5 0 1 1 21 12z"/>
                                </svg>
                                Nomor WhatsApp Belum Tersedia
                            </span>
                        @endif
                    </div>

                </article>
            @empty
                <div class="rounded-[28px] border border-pink-100 bg-white p-10 text-center shadow-sm">
                    <p class="font-serif text-lg font-semibold text-ink">Belum ada pelanggan terdaftar</p>
                    <p class="mt-1 text-sm text-muted">Pelanggan yang mendaftar di TAC Floristry akan muncul di sini.</p>
                </div>
            @endforelse
        </section>

        @if($users->hasPages())
            <div class="pt-2">
                {{ $users->links() }}
            </div>
        @endif

    </div>
@endsection
