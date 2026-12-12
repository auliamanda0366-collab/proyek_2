@extends('admin.layouts.app')

@section('title', 'Katalog & Edit Produk')

@section('content')
@php
    $produkList = $produk ?? collect();
    $kategoriList = $kategori ?? collect();
    $produkAktif = $produkList->where('status_produk', 'tersedia')->count();
    $produkNonaktif = $produkList->count() - $produkAktif;
@endphp

    <div class="mx-auto max-w-3xl space-y-5"
         x-data="{
            search: '',
            selectedCategory: 'all',
            sortMode: 'default',
            cycleSort() {
                const modes = ['default', 'price_asc', 'price_desc'];
                const next = (modes.indexOf(this.sortMode) + 1) % modes.length;
                this.sortMode = modes[next];
                this.applySort();
            },
            applySort() {
                const container = this.$refs.productContainer;
                if (!container) return;
                const cards = Array.from(container.querySelectorAll('.produk-card'));
                cards.sort((a, b) => {
                    if (this.sortMode === 'price_asc') {
                        return Number(a.dataset.price) - Number(b.dataset.price);
                    }
                    if (this.sortMode === 'price_desc') {
                        return Number(b.dataset.price) - Number(a.dataset.price);
                    }
                    return Number(a.dataset.index) - Number(b.dataset.index);
                });
                cards.forEach(c => container.appendChild(c));
            },
            matchesCard(name, categoryId) {
                const matchCat = this.selectedCategory === 'all' || String(categoryId) === String(this.selectedCategory);
                const q = this.search.trim().toLowerCase();
                const matchSearch = q === '' || name.toLowerCase().includes(q);
                return matchCat && matchSearch;
            }
         }">

        <!-- HEADING -->
        <section>
            <h1 class="font-serif text-3xl font-bold leading-tight text-ink md:text-4xl">
                Katalog &amp; Edit<br class="sm:hidden"> Produk
            </h1>
            <p class="mt-1.5 text-sm text-muted">
                Kelola ketersediaan buket, ubah harga, foto, dan tampil/tidaknya di katalog pelanggan
            </p>
        </section>

        <!-- TOMBOL TAMBAH BUKET BARU & EDIT CUSTOM -->
        <section class="grid gap-3 sm:grid-cols-2">
            <a href="{{ route('admin.produk.create') }}"
               class="flex w-full items-center justify-center gap-2.5 rounded-full bg-mauve py-4 text-sm font-semibold text-white shadow-sm transition hover:bg-mauvedark">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" d="M12 8v8M8 12h8"/>
                </svg>
                <span>+ Tambah Buket Baru</span>
            </a>

            <a href="{{ route('admin.custom.index') }}"
               class="flex w-full items-center justify-center gap-2.5 rounded-full border border-pink-200 bg-pinksoft py-4 text-sm font-semibold text-mauve shadow-sm transition hover:bg-pink-100">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.6 4.4L18 9l-4.4 1.6L12 15l-1.6-4.4L6 9l4.4-1.6L12 3z"/>
                </svg>
                <span>Edit Custom Buket</span>
            </a>
        </section>

        <!-- RINGKASAN BULAT (DITAMPILKAN & DISEMBUNYIKAN) -->
        <section class="rounded-[28px] bg-pinksoft/70 px-4 py-5 sm:px-5 sm:py-6">
            <div class="flex items-center justify-center gap-4 sm:gap-10">
                <div class="flex h-28 w-28 flex-col items-center justify-center rounded-full bg-white text-center shadow-sm sm:h-36 sm:w-36">
                    <span class="text-[11px] font-medium text-muted sm:text-xs">Ditampilkan</span>
                    <span class="mt-1 font-serif text-2xl font-bold text-mauve sm:text-3xl">{{ $produkAktif }}</span>
                    <span class="mt-0.5 text-[10px] font-semibold text-sageDark sm:text-[11px]">Bisa Dipesan</span>
                </div>

                <div class="flex h-28 w-28 flex-col items-center justify-center rounded-full bg-white text-center shadow-sm sm:h-36 sm:w-36">
                    <span class="text-[11px] font-medium text-muted sm:text-xs">Disembunyikan</span>
                    <span class="mt-1 font-serif text-2xl font-bold text-muted sm:text-3xl">{{ $produkNonaktif }}</span>
                    <span class="mt-0.5 text-[10px] font-semibold text-muted sm:text-[11px]">Tidak Tampil</span>
                </div>
            </div>
        </section>

        <!-- SEARCH & SORT -->
        <section class="flex items-center gap-3">
            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-muted"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <circle cx="11" cy="11" r="7"/>
                    <path stroke-linecap="round" d="m20 20-3.5-3.5"/>
                </svg>
                <input type="text"
                       x-model="search"
                       placeholder="Cari nama buket atau kategori..."
                       class="w-full rounded-full border border-pink-100/80 bg-white py-3.5 pl-12 pr-5 text-sm text-ink placeholder:text-muted shadow-sm outline-none transition focus:border-mauve">
            </div>

            <button type="button"
                    @click="cycleSort()"
                    :title="sortMode === 'price_asc' ? 'Urut: Harga Termurah' : (sortMode === 'price_desc' ? 'Urut: Harga Termahal' : 'Urut: Terbaru')"
                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-pink-100/80 bg-white text-ink shadow-sm transition hover:border-mauve hover:text-mauve"
                    :class="sortMode !== 'default' ? 'border-mauve text-mauve bg-pinksoft/40' : ''">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 4v16m0 0-3-3m3 3 3-3M17 20V4m0 0-3 3m3-3 3 3"/>
                </svg>
            </button>
        </section>

        <!-- FILTER KATEGORI PILLS -->
        <section class="flex gap-2 overflow-x-auto pb-1 hide-scrollbar">
            <button type="button"
                    @click="selectedCategory = 'all'"
                    class="shrink-0 rounded-full px-4 py-2 text-xs font-semibold transition"
                    :class="selectedCategory === 'all' ? 'bg-mauve text-white shadow-sm' : 'bg-pinksoft/80 text-ink hover:bg-pink-100'">
                Semua ({{ $produkList->count() }})
            </button>

            @foreach($kategoriList as $kat)
                <button type="button"
                        @click="selectedCategory = '{{ $kat->id_kategori }}'"
                        class="shrink-0 rounded-full px-4 py-2 text-xs font-semibold transition"
                        :class="selectedCategory === '{{ $kat->id_kategori }}' ? 'bg-mauve text-white shadow-sm' : 'bg-pinksoft/80 text-ink hover:bg-pink-100'">
                    {{ $kat->nama_kategori }} ({{ $kat->produk_count ?? 0 }})
                </button>
            @endforeach
        </section>

        <!-- DAFTAR PRODUK -->
        <section class="space-y-4" x-ref="productContainer">
            @forelse($produkList as $item)
                @php
                    $isAvailable = $item->status_produk === 'tersedia';
                    $badgeText = $isAvailable ? ($item->kategori->nama_kategori ?? 'Koleksi') : 'Disembunyikan';
                    $badgeClass = $isAvailable
                        ? ($loop->index % 3 === 1 ? 'bg-[#4E614B]/90 text-white' : ($loop->index % 3 === 2 ? 'bg-sage text-sageDark' : 'bg-mauve/90 text-white'))
                        : 'bg-ink/75 text-white';

                    $searchableText = trim(($item->nama_produk ?? '') . ' ' . ($item->kategori->nama_kategori ?? '') . ' ' . ($item->deskripsi_produk ?? ''));
                    $varianHarga = ($varianHargaMap[$item->id_produk] ?? null) ?: \App\Support\ProdukVarianHarga::getForProduk($item);
                    $minHarga = \App\Support\ProdukVarianHarga::minPrice($varianHarga);
                @endphp

                <article class="produk-card rounded-[28px] border border-pink-100/80 bg-white p-5 shadow-sm transition hover:shadow-md {{ $isAvailable ? '' : 'opacity-85' }}"
                         data-index="{{ $loop->index }}"
                         data-price="{{ (float) $minHarga }}"
                         x-show="matchesCard(@js($searchableText), '{{ $item->id_kategori }}')">

                    <div class="flex items-start gap-3 sm:gap-5">
                        <!-- KIRI: FOTO BULAT + EDIT BUKET -->
                        <div class="flex w-24 shrink-0 flex-col items-center sm:w-32">
                            <div class="relative h-24 w-24 overflow-hidden rounded-full bg-pinksoft shadow-inner sm:h-32 sm:w-32">
                                @if($item->gambar)
                                    <img src="{{ asset($item->gambar) }}"
                                         alt="{{ $item->nama_produk }}"
                                         class="h-full w-full object-cover {{ $isAvailable ? '' : 'grayscale-[40%]' }}">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-mauve/50">
                                        <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                            <path d="M12 21v-8m0 0C5 13 4 8 4 5c5 0 8 2 8 8zm0 0c0-6 4-9 8-9 0 5-2 9-8 9zM7 21h10"/>
                                        </svg>
                                    </div>
                                @endif

                                <span class="absolute left-1/2 top-2.5 -translate-x-1/2 whitespace-nowrap rounded-full px-2.5 py-0.5 text-[10px] font-bold shadow-sm {{ $badgeClass }}">
                                    {{ $badgeText }}
                                </span>
                            </div>

                            <a href="{{ route('admin.produk.edit', $item->id_produk) }}"
                               class="mt-3.5 inline-flex w-full items-center justify-center gap-1.5 rounded-full bg-pinksoft px-3 py-2 text-xs font-semibold text-ink transition hover:bg-pink-100">
                                <svg class="h-3.5 w-3.5 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16z"/>
                                </svg>
                                <span>Edit Buket</span>
                            </a>
                        </div>

                        <!-- KANAN: INFO PRODUK + TOGGLE TAMPILKAN -->
                        <div class="flex min-w-0 flex-1 flex-col justify-between">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h2 class="text-base font-bold leading-snug text-ink sm:text-lg">
                                        {{ $item->nama_produk }}
                                    </h2>

                                    <p class="mt-2 text-base font-bold leading-tight text-mauve sm:text-lg">
                                        {{ \App\Support\ProdukVarianHarga::formatRange($varianHarga) }}
                                    </p>

                                    <div class="mt-2 flex flex-wrap gap-1.5">
                                        <span class="inline-flex items-center gap-1 rounded-full border border-pink-100 bg-blush px-2.5 py-0.5 text-[11px] font-semibold text-ink">
                                            <span class="text-sageDark">Small:</span>
                                            <span>Rp {{ number_format($varianHarga['small'], 0, ',', '.') }}</span>
                                        </span>
                                        <span class="inline-flex items-center gap-1 rounded-full border border-pink-100 bg-blush px-2.5 py-0.5 text-[11px] font-semibold text-ink">
                                            <span class="text-mauve">Medium:</span>
                                            <span>Rp {{ number_format($varianHarga['medium'], 0, ',', '.') }}</span>
                                        </span>
                                        <span class="inline-flex items-center gap-1 rounded-full border border-pink-100 bg-blush px-2.5 py-0.5 text-[11px] font-semibold text-ink">
                                            <span class="text-pinkmain">Large:</span>
                                            <span>Rp {{ number_format($varianHarga['large'], 0, ',', '.') }}</span>
                                        </span>
                                    </div>

                                    <div class="mt-2.5">
                                        @if($isAvailable)
                                            <span class="inline-block rounded-full bg-sage px-3 py-1 text-xs font-semibold text-sageDark">
                                                Ditampilkan • Bisa Dipesan
                                            </span>
                                        @else
                                            <span class="inline-block rounded-full bg-pinksoft px-3 py-1 text-xs font-semibold text-muted">
                                                Disembunyikan dari User
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- TOGGLE TAMPILKAN / SEMBUNYIKAN UNTUK USER -->
                                <form action="{{ route('admin.produk.toggle-status', $item->id_produk) }}" method="POST" class="shrink-0">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            role="switch"
                                            aria-checked="{{ $isAvailable ? 'true' : 'false' }}"
                                            title="{{ $isAvailable ? 'Klik untuk sembunyikan dari user' : 'Klik untuk tampilkan ke user' }}"
                                            class="relative inline-flex h-7 w-12 items-center rounded-full transition {{ $isAvailable ? 'bg-mauve' : 'bg-pink-200' }}">
                                        <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition {{ $isAvailable ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                    </button>
                                </form>
                            </div>

                            <!-- HAPUS HALUS DI BAWAH -->
                            <div class="mt-4 flex items-center justify-between gap-2 pt-2">
                                <span class="text-[11px] text-muted">
                                    {{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                                </span>

                                <form action="{{ route('admin.produk.destroy', $item->id_produk) }}" method="POST"
                                      onsubmit="return confirm('Hapus buket ini dari katalog?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-semibold text-red-500 transition hover:bg-red-50">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/>
                                        </svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-[28px] border border-pink-100 bg-white p-10 text-center shadow-sm">
                    <p class="font-serif text-lg font-semibold text-ink">Belum ada produk buket</p>
                    <p class="mt-1 text-sm text-muted">Tambahkan buket pertama Anda untuk mulai mengisi katalog.</p>
                </div>
            @endforelse
        </section>

        <!-- TIPS TAC FLORISTRY -->
        <section class="rounded-[26px] bg-pinksoft/70 p-5">
            <div class="flex items-start gap-3.5">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white text-mauve shadow-sm">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.8 4.8L18.5 9.5l-4.7 1.7L12 16l-1.8-4.8L5.5 9.5l4.7-1.7L12 3zM5 18l.8 2 .8-2 2-.8-2-.8L5.8 14l-.8 2-2 .8 2 .8z"/>
                    </svg>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-ink">Tips TAC Floristry</h3>
                    <p class="mt-1 text-xs leading-5 text-muted">
                        Gunakan tombol geser di kanan atas setiap produk untuk mengatur apakah buket ditampilkan dan dapat dipesan oleh pelanggan.
                    </p>
                </div>
            </div>
        </section>

    </div>
@endsection
