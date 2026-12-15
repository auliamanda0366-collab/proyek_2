@extends('admin.layouts.app')

@section('title', 'Kelola Custom Buket')

@section('content')
    <div class="mx-auto max-w-2xl space-y-5"
         x-data="customAdminEditor(@js($config))">

        <!-- BACK & HEADING -->
        <section>
            <a href="{{ route('admin.produk.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-ink transition hover:text-mauve">
                <span>←</span>
                <span>Kembali ke Daftar Produk</span>
            </a>
            <h1 class="mt-2 font-serif text-3xl font-bold text-ink md:text-4xl">Kelola Custom Buket</h1>
            <p class="mt-1 text-sm text-muted">
                Edit isi pilihan custom buket yang tampil di halaman Custom pelanggan secara real-time.
            </p>
        </section>

        @if($errors->any())
            <div class="rounded-2xl border border-red-100 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-semibold">Periksa kembali input Anda:</p>
                <ul class="mt-1.5 list-disc space-y-1 pl-5 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM UTAMA PENGATURAN PILIHAN CUSTOM -->
        <form action="{{ route('admin.custom.update') }}"
              method="POST"
              @submit="syncJson()"
              class="space-y-5">
            @csrf
            <input type="hidden" name="config_json" x-ref="configJsonInput">

            <!-- BAR AKSI CEPAT (MIRIP FLOATING PILL PRODUK) -->
            <div class="sticky top-20 z-30 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-pink-100 bg-white/95 p-3 shadow-md backdrop-blur sm:flex-nowrap sm:rounded-full sm:p-2.5 sm:pl-5">
                <div class="min-w-0">
                    <p class="truncate text-xs font-bold text-ink">Editor Isi Custom Buket</p>
                    <p class="truncate text-[11px] text-muted">Perubahan langsung sinkron ke halaman user</p>
                </div>

                <button type="submit"
                        class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-full bg-mauve px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-mauvedark sm:w-auto sm:text-sm">
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                    </svg>
                    <span>Simpan &amp; Publikasikan</span>
                </button>
            </div>

            <!-- CARD 1: KATEGORI KREASI -->
            <section class="rounded-[28px] border border-pink-100/80 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.6 4.4L18 9l-4.4 1.6L12 15l-1.6-4.4L6 9l4.4-1.6L12 3z"/>
                        </svg>
                        <h2 class="text-base font-bold text-ink">1. Kategori Kreasi</h2>
                    </div>
                    <span class="rounded-full bg-pinksoft px-3 py-1 text-[11px] font-semibold text-mauve"
                          x-text="data.categories.length + ' Pilihan'"></span>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, idx) in data.categories" :key="'cat-' + idx">
                        <div class="rounded-2xl bg-pinksoft/60 p-4">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full" :class="item.active ? 'bg-mauve' : 'bg-pink-200'"></span>
                                    <span class="text-xs font-bold text-muted" x-text="'Kategori #' + (idx + 1)"></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button"
                                            @click="item.active = !item.active"
                                            class="relative inline-flex h-6 w-11 items-center rounded-full transition"
                                            :class="item.active ? 'bg-mauve' : 'bg-pink-200'"
                                            title="Tampilkan / Sembunyikan">
                                        <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition"
                                              :class="item.active ? 'translate-x-6' : 'translate-x-1'"></span>
                                    </button>
                                    <button type="button"
                                            @click="removeItem('categories', idx)"
                                            class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-semibold text-red-500 hover:bg-red-100">
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            <div class="mt-3 grid gap-2.5 sm:grid-cols-2">
                                <div class="rounded-xl bg-white p-3 shadow-sm">
                                    <label class="block text-[11px] text-muted">Nama Kategori</label>
                                    <input type="text"
                                           x-model="item.name"
                                           placeholder="Contoh: Bunga Segar"
                                           class="mt-1 w-full border-0 bg-transparent p-0 text-sm font-bold text-ink outline-none">
                                </div>
                                <div class="rounded-xl bg-white p-3 shadow-sm">
                                    <label class="block text-[11px] text-muted">Keterangan Singkat</label>
                                    <input type="text"
                                           x-model="item.description"
                                           placeholder="Contoh: Harum & alami"
                                           class="mt-1 w-full border-0 bg-transparent p-0 text-sm text-ink outline-none">
                                </div>
                            </div>
                        </div>
                    </template>

                    <button type="button"
                            @click="addCategory()"
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-pinksoft/80 py-3 text-xs font-semibold text-mauve transition hover:bg-pink-100 sm:text-sm">
                        <span>+ Tambah Kategori Kreasi</span>
                    </button>
                </div>
            </section>

            <!-- CARD 2: UKURAN BUKET -->
            <section class="rounded-[28px] border border-pink-100/80 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <rect x="4" y="4" width="16" height="16" rx="3"/>
                            <path stroke-linecap="round" d="M8 12h8M12 8v8"/>
                        </svg>
                        <h2 class="text-base font-bold text-ink">2. Pilihan Ukuran (Small, Medium, Large &amp; Custom Ukuran)</h2>
                    </div>
                    <span class="rounded-full bg-pinksoft px-3 py-1 text-[11px] font-semibold text-mauve"
                          x-text="data.sizes.length + ' Ukuran'"></span>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, idx) in data.sizes" :key="'size-' + idx">
                        <div class="rounded-2xl bg-pinksoft/60 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full" :class="item.active ? 'bg-mauve' : 'bg-pink-200'"></span>
                                    <span class="text-sm font-bold text-ink" x-text="item.name || ('Ukuran #' + (idx + 1))"></span>
                                    <span x-show="item.is_custom || (item.name || '').toLowerCase().includes('custom')"
                                          class="rounded-full bg-white px-2 py-0.5 text-[10px] font-bold text-mauve">CUSTOM</span>
                                    <span x-show="item.favorite"
                                          class="rounded-full bg-mauve px-2 py-0.5 text-[10px] font-bold text-white">FAVORIT</span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <button type="button"
                                            @click="setFavoriteSize(idx)"
                                            class="rounded-full px-2.5 py-1 text-[11px] font-semibold transition"
                                            :class="item.favorite ? 'bg-mauve text-white' : 'bg-white text-muted hover:text-mauve'">
                                        Favorit
                                    </button>
                                    <button type="button"
                                            @click="item.active = !item.active"
                                            class="relative inline-flex h-6 w-11 items-center rounded-full transition"
                                            :class="item.active ? 'bg-mauve' : 'bg-pink-200'">
                                        <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition"
                                              :class="item.active ? 'translate-x-6' : 'translate-x-1'"></span>
                                    </button>
                                    <button type="button"
                                            @click="removeItem('sizes', idx)"
                                            class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-semibold text-red-500 hover:bg-red-100">
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            <div class="mt-3 grid gap-2.5 sm:grid-cols-2">
                                <div class="rounded-xl bg-white p-3 shadow-sm">
                                    <label class="block text-[11px] text-muted">Nama Ukuran</label>
                                    <input type="text"
                                           x-model="item.name"
                                           placeholder="Contoh: Custom Ukuran"
                                           class="mt-1 w-full border-0 bg-transparent p-0 text-sm font-bold text-ink outline-none">
                                </div>
                                <div class="rounded-xl bg-white p-3 shadow-sm">
                                    <label class="block text-[11px] text-muted">Keterangan Ukuran (Opsional)</label>
                                    <input type="text"
                                           x-model="item.description"
                                           placeholder="Contoh: Ukuran bebas sesuai permintaan"
                                           class="mt-1 w-full border-0 bg-transparent p-0 text-sm text-ink outline-none">
                                </div>
                            </div>
                        </div>
                    </template>

                    <button type="button"
                            @click="addSize()"
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-pinksoft/80 py-3 text-xs font-semibold text-mauve transition hover:bg-pink-100 sm:text-sm">
                        <span>+ Tambah Pilihan Ukuran</span>
                    </button>
                </div>
            </section>

            <!-- CARD 3: PALET WARNA UTAMA -->
            <section class="rounded-[28px] border border-pink-100/80 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <circle cx="9" cy="10" r="1.2" fill="currentColor"/>
                            <circle cx="15" cy="10" r="1.2" fill="currentColor"/>
                            <circle cx="12" cy="15" r="1.2" fill="currentColor"/>
                        </svg>
                        <h2 class="text-base font-bold text-ink">3. Palet Warna Utama</h2>
                    </div>
                    <span class="rounded-full bg-pinksoft px-3 py-1 text-[11px] font-semibold text-mauve"
                          x-text="data.colors.length + ' Warna'"></span>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, idx) in data.colors" :key="'color-' + idx">
                        <div class="flex flex-wrap items-center gap-3 rounded-2xl bg-pinksoft/60 p-3.5">
                            <input type="color"
                                   x-model="item.hex"
                                   class="h-10 w-10 shrink-0 cursor-pointer rounded-full border-2 border-white bg-transparent p-0 shadow-sm">

                            <div class="grid flex-1 gap-2 sm:grid-cols-2">
                                <input type="text"
                                       x-model="item.name"
                                       placeholder="Nama Warna (Dusty Rose)"
                                       class="w-full rounded-xl bg-white px-3 py-2 text-xs font-bold text-ink shadow-sm outline-none focus:ring-1 focus:ring-mauve">
                                <input type="text"
                                       x-model="item.label"
                                       placeholder="Label Singkat (Rose)"
                                       class="w-full rounded-xl bg-white px-3 py-2 text-xs text-ink shadow-sm outline-none focus:ring-1 focus:ring-mauve">
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button"
                                        @click="item.active = !item.active"
                                        class="relative inline-flex h-6 w-11 items-center rounded-full transition"
                                        :class="item.active ? 'bg-mauve' : 'bg-pink-200'">
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition"
                                          :class="item.active ? 'translate-x-6' : 'translate-x-1'"></span>
                                </button>
                                <button type="button"
                                        @click="removeItem('colors', idx)"
                                        class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-semibold text-red-500 hover:bg-red-100">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </template>

                    <button type="button"
                            @click="addColor()"
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-pinksoft/80 py-3 text-xs font-semibold text-mauve transition hover:bg-pink-100 sm:text-sm">
                        <span>+ Tambah Palet Warna</span>
                    </button>
                </div>
            </section>

            <!-- CARD 4: WRAPPING & PITA SATIN -->
            <section class="rounded-[28px] border border-pink-100/80 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-4 flex items-center gap-2.5">
                    <svg class="h-5 w-5 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 8 4.5-8 4.5-8-4.5L12 3zm-8 9 8 4.5 8-4.5M4 16.5 12 21l8-4.5"/>
                    </svg>
                    <h2 class="text-base font-bold text-ink">4. Wrapping &amp; Pita Satin</h2>
                </div>

                <!-- WRAPPING -->
                <p class="mb-2.5 text-xs font-bold uppercase tracking-wider text-muted">Tipe Kertas Pembungkus</p>
                <div class="mb-5 space-y-2.5">
                    <template x-for="(item, idx) in data.wrappings" :key="'wrap-' + idx">
                        <div class="flex flex-wrap items-center gap-2.5 rounded-2xl bg-pinksoft/60 p-3 sm:flex-nowrap">
                            <input type="text"
                                   x-model="item.name"
                                   placeholder="Nama kertas wrapping"
                                   class="min-w-0 flex-1 rounded-xl bg-white px-3.5 py-2 text-sm font-semibold text-ink shadow-sm outline-none focus:ring-1 focus:ring-mauve">

                            <button type="button"
                                    @click="item.active = !item.active"
                                    class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition"
                                    :class="item.active ? 'bg-mauve' : 'bg-pink-200'">
                                <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition"
                                      :class="item.active ? 'translate-x-6' : 'translate-x-1'"></span>
                            </button>
                            <button type="button"
                                    @click="removeItem('wrappings', idx)"
                                    class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-semibold text-red-500 hover:bg-red-100">
                                Hapus
                            </button>
                        </div>
                    </template>

                    <button type="button"
                            @click="addWrapping()"
                            class="flex w-full items-center justify-center rounded-full bg-pinksoft/80 py-2.5 text-xs font-semibold text-mauve transition hover:bg-pink-100">
                        + Tambah Wrapping
                    </button>
                </div>

                <!-- PITA SATIN -->
                <p class="mb-2.5 text-xs font-bold uppercase tracking-wider text-muted">Aksen Pita Satin</p>
                <div class="space-y-2.5">
                    <template x-for="(item, idx) in data.ribbons" :key="'rib-' + idx">
                        <div class="flex flex-wrap items-center gap-2.5 rounded-2xl bg-pinksoft/60 p-3 sm:flex-nowrap">
                            <input type="text"
                                   x-model="item.name"
                                   placeholder="Nama model / warna pita"
                                   class="min-w-0 flex-1 rounded-xl bg-white px-3.5 py-2 text-sm font-semibold text-ink shadow-sm outline-none focus:ring-1 focus:ring-mauve">

                            <button type="button"
                                    @click="item.active = !item.active"
                                    class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition"
                                    :class="item.active ? 'bg-mauve' : 'bg-pink-200'">
                                <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition"
                                      :class="item.active ? 'translate-x-6' : 'translate-x-1'"></span>
                            </button>
                            <button type="button"
                                    @click="removeItem('ribbons', idx)"
                                    class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-semibold text-red-500 hover:bg-red-100">
                                Hapus
                            </button>
                        </div>
                    </template>

                    <button type="button"
                            @click="addRibbon()"
                            class="flex w-full items-center justify-center rounded-full bg-pinksoft/80 py-2.5 text-xs font-semibold text-mauve transition hover:bg-pink-100">
                        + Tambah Pita Satin
                    </button>
                </div>
            </section>

            <!-- CARD 5: TARGET BUDGET (HARGA CUSTOM) -->
            <section class="rounded-[28px] border border-pink-100/80 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8z"/>
                            <circle cx="7" cy="7" r="1.5"/>
                        </svg>
                        <h2 class="text-base font-bold text-ink">5. Pilihan Target Budget</h2>
                    </div>
                    <span class="rounded-full bg-pinksoft px-3 py-1 text-[11px] font-semibold text-mauve"
                          x-text="data.budgets.length + ' Paket'"></span>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, idx) in data.budgets" :key="'bud-' + idx">
                        <div class="rounded-2xl bg-pinksoft/60 p-4">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex flex-1 items-center gap-2">
                                    <span class="h-2.5 w-2.5 shrink-0 rounded-full" :class="item.active ? 'bg-mauve' : 'bg-pink-200'"></span>
                                    <input type="text"
                                           x-model="item.label"
                                           placeholder="Label (Rp 150k - 250k)"
                                           class="w-full bg-transparent text-sm font-bold text-ink outline-none">
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button"
                                            @click="item.active = !item.active"
                                            class="relative inline-flex h-6 w-11 items-center rounded-full transition"
                                            :class="item.active ? 'bg-mauve' : 'bg-pink-200'">
                                        <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition"
                                              :class="item.active ? 'translate-x-6' : 'translate-x-1'"></span>
                                    </button>
                                    <button type="button"
                                            @click="removeItem('budgets', idx)"
                                            class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-semibold text-red-500 hover:bg-red-100">
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            <div class="mt-3 grid gap-2.5 sm:grid-cols-2">
                                <div class="rounded-xl bg-white p-3 shadow-sm">
                                    <label class="block text-[11px] text-muted">Budget Minimum</label>
                                    <div class="mt-1 flex items-center gap-1">
                                        <span class="text-sm font-bold text-mauve">Rp</span>
                                        <input type="number"
                                               x-model.number="item.min"
                                               min="0"
                                               class="w-full border-0 bg-transparent p-0 text-base font-bold text-mauve outline-none">
                                    </div>
                                </div>
                                <div class="rounded-xl bg-white p-3 shadow-sm">
                                    <label class="block text-[11px] text-muted">Harga / Target Maksimal</label>
                                    <div class="mt-1 flex items-center gap-1">
                                        <span class="text-sm font-bold text-mauve">Rp</span>
                                        <input type="number"
                                               x-model.number="item.max"
                                               min="0"
                                               class="w-full border-0 bg-transparent p-0 text-base font-bold text-mauve outline-none">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <button type="button"
                            @click="addBudget()"
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-pinksoft/80 py-3 text-xs font-semibold text-mauve transition hover:bg-pink-100 sm:text-sm">
                        <span>+ Tambah Pilihan Budget</span>
                    </button>
                </div>
            </section>

            <!-- CARD 6: TEMA KARTU UCAPAN -->
            <section class="rounded-[28px] border border-pink-100/80 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"/>
                        </svg>
                        <h2 class="text-base font-bold text-ink">6. Tema Kartu Ucapan</h2>
                    </div>
                </div>

                <div class="space-y-2.5">
                    <template x-for="(item, idx) in data.themes" :key="'theme-' + idx">
                        <div class="flex flex-wrap items-center gap-2.5 rounded-2xl bg-pinksoft/60 p-3 sm:flex-nowrap">
                            <input type="text"
                                   x-model="item.emoji"
                                   maxlength="4"
                                   class="w-12 shrink-0 rounded-xl bg-white py-2 text-center text-base shadow-sm outline-none">

                            <input type="text"
                                   x-model="item.name"
                                   placeholder="Nama tema kartu"
                                   class="min-w-0 flex-1 rounded-xl bg-white px-3.5 py-2 text-sm font-semibold text-ink shadow-sm outline-none focus:ring-1 focus:ring-mauve">

                            <button type="button"
                                    @click="item.active = !item.active"
                                    class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition"
                                    :class="item.active ? 'bg-mauve' : 'bg-pink-200'">
                                <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition"
                                      :class="item.active ? 'translate-x-6' : 'translate-x-1'"></span>
                            </button>
                            <button type="button"
                                    @click="removeItem('themes', idx)"
                                    class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-semibold text-red-500 hover:bg-red-100">
                                Hapus
                            </button>
                        </div>
                    </template>

                    <button type="button"
                            @click="addTheme()"
                            class="flex w-full items-center justify-center rounded-full bg-pinksoft/80 py-2.5 text-xs font-semibold text-mauve transition hover:bg-pink-100">
                        + Tambah Tema Kartu
                    </button>
                </div>
            </section>

            <!-- TOMBOL SIMPAN BAWAH -->
            <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-full bg-mauve py-4 text-sm font-semibold text-white shadow-sm transition hover:bg-mauvedark">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                </svg>
                <span>Simpan &amp; Publikasikan Pengaturan Custom</span>
            </button>
        </form>

        <!-- CARD 7: GALERI INSPIRASI KREASI CUSTOM (TAMBAH PRODUK BARU ATAU DARI KATALOG) -->
        @php
            $existingInspProductIds = collect($config['inspirations'] ?? [])
                ->pluck('product_id')
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->all();
            $existingInspIds = collect($config['inspirations'] ?? [])
                ->pluck('id')
                ->map(fn ($id) => (string) $id)
                ->all();
            $catalogProducts = $produkList ?? collect();
        @endphp
        <section class="rounded-[28px] border border-pink-100/80 bg-white p-5 shadow-sm sm:p-6"
                 x-data="{
                    inspSearch: '',
                    addTab: 'custom',
                    newPreview: '',
                    editModalOpen: false,
                    editItem: { id: '', title: '', price: 0, description: '', image: '', updateUrl: '' },
                    editPreview: '',
                    openEditModal(item) {
                        this.editItem = Object.assign({}, item);
                        this.editPreview = item.image || '';
                        this.editModalOpen = true;
                        if (this.$refs.editImageInput) {
                            this.$refs.editImageInput.value = '';
                        }
                    }
                 }">
            <div class="mb-2 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <svg class="h-5 w-5 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <circle cx="8.5" cy="9.5" r="1.5"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5-6 6-2-2-5 5"/>
                    </svg>
                    <h2 class="text-base font-bold text-ink">7. Galeri Inspirasi Kreasi Custom</h2>
                </div>
                <span class="rounded-full bg-pinksoft px-3 py-1 text-[11px] font-semibold text-mauve">
                    {{ count($config['inspirations'] ?? []) }} Produk
                </span>
            </div>
            <p class="mb-4 text-xs text-muted">
                Kelola contoh kreasi custom: edit gambar, judul, harga, &amp; deskripsi, hapus item, pilih dari katalog, atau tambahkan jenis produk baru di luar katalog.
            </p>

            <!-- DAFTAR INSPIRASI SAAT INI -->
            @if(!empty($config['inspirations']))
                <div class="mb-5 grid grid-cols-2 gap-3 sm:grid-cols-3">
                    @foreach($config['inspirations'] as $insp)
                        @php
                            $imgSrc = str_starts_with($insp['image'] ?? '', 'http')
                                ? $insp['image']
                                : asset($insp['image'] ?? 'images/bunga-1.jpg');
                            $editPayload = [
                                'id' => (string) ($insp['id'] ?? ''),
                                'title' => (string) ($insp['title'] ?? ''),
                                'price' => (int) ($insp['price'] ?? 0),
                                'description' => (string) ($insp['description'] ?? ''),
                                'image' => $imgSrc,
                                'updateUrl' => route('admin.custom.inspirasi.update', $insp['id']),
                            ];
                        @endphp
                        <div class="flex flex-col justify-between overflow-hidden rounded-2xl border border-pink-100 bg-blush/50 p-2.5">
                            <div>
                                <img src="{{ $imgSrc }}"
                                     alt="{{ $insp['title'] ?? 'Inspirasi' }}"
                                     class="h-28 w-full rounded-xl object-cover">
                                <p class="mt-2 truncate text-xs font-bold text-ink">{{ $insp['title'] ?? '-' }}</p>
                                <p class="text-xs font-semibold text-mauve">
                                    Rp {{ number_format($insp['price'] ?? 0, 0, ',', '.') }}
                                </p>
                                @if(!empty($insp['description']))
                                    <p class="mt-1 line-clamp-2 text-[11px] leading-4 text-muted">
                                        {{ $insp['description'] }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-2.5 flex flex-col gap-1.5">
                                <button type="button"
                                        @click='openEditModal(@json($editPayload))'
                                        class="flex w-full items-center justify-center gap-1 rounded-full bg-pinksoft py-1.5 text-[11px] font-semibold text-mauve transition hover:bg-pink-100">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16z"/>
                                    </svg>
                                    <span>Edit Gambar &amp; Detail</span>
                                </button>

                                <form action="{{ route('admin.custom.inspirasi.destroy', $insp['id']) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus item ini dari galeri inspirasi?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full rounded-full bg-red-50 py-1.5 text-[11px] font-semibold text-red-500 transition hover:bg-red-100">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- TAMBAH INSPIRASI: JENIS PRODUK BARU ATAU PILIH DARI KATALOG -->
            <div class="space-y-4 rounded-2xl bg-pinksoft/60 p-4">
                <div class="flex flex-wrap gap-2">
                    <button type="button"
                            @click="addTab = 'custom'"
                            class="rounded-full px-4 py-2 text-xs font-semibold transition"
                            :class="addTab === 'custom' ? 'bg-mauve text-white shadow-sm' : 'bg-white text-ink hover:bg-pink-100'">
                        + Tambah Jenis Produk Baru
                    </button>
                    <button type="button"
                            @click="addTab = 'catalog'"
                            class="rounded-full px-4 py-2 text-xs font-semibold transition"
                            :class="addTab === 'catalog' ? 'bg-mauve text-white shadow-sm' : 'bg-white text-ink hover:bg-pink-100'">
                        Pilih dari Katalog
                    </button>
                </div>

                <!-- TAB 1: TAMBAH JENIS PRODUK BARU (DI LUAR KATALOG) -->
                <form action="{{ route('admin.custom.inspirasi.store-custom') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      x-show="addTab === 'custom'"
                      class="space-y-3">
                    @csrf

                    <input type="file"
                           name="image"
                           accept="image/*"
                           x-ref="newInspFile"
                           @change="const f = $event.target.files[0]; if (f) { const r = new FileReader(); r.onload = e => newPreview = e.target.result; r.readAsDataURL(f); }"
                           class="hidden"
                           required>

                    <button type="button"
                            @click="$refs.newInspFile.click()"
                            class="flex h-36 w-full flex-col items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-pink-200 bg-white text-mauve transition hover:bg-blush">
                        <template x-if="newPreview">
                            <img :src="newPreview" alt="Preview Jenis Produk Baru" class="h-full w-full object-cover">
                        </template>
                        <template x-if="!newPreview">
                            <div class="flex flex-col items-center gap-1.5 px-4 text-center">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                                    <path stroke-linecap="round" d="M12 9v6M9 12h6"/>
                                </svg>
                                <span class="text-xs font-semibold">Klik untuk unggah 1 foto produk baru</span>
                                <span class="text-[11px] text-muted">JPG, PNG, WEBP • maks. 10 MB</span>
                            </div>
                        </template>
                    </button>

                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <div class="rounded-xl bg-white p-3 shadow-sm">
                            <label for="new_insp_title" class="block text-[11px] text-muted">Nama / Jenis Produk *</label>
                            <input type="text"
                                   id="new_insp_title"
                                   name="title"
                                   value="{{ old('title') }}"
                                   placeholder="Contoh: Buket Balon &amp; Boneka"
                                   class="mt-1 w-full border-0 bg-transparent p-0 text-xs font-bold text-ink outline-none"
                                   required>
                        </div>

                        <div class="rounded-xl bg-white p-3 shadow-sm">
                            <label for="new_insp_price" class="block text-[11px] text-muted">Harga Referensi *</label>
                            <div class="mt-1 flex items-center gap-1">
                                <span class="text-xs font-bold text-mauve">Rp</span>
                                <input type="number"
                                       id="new_insp_price"
                                       name="price"
                                       value="{{ old('price') }}"
                                       min="0"
                                       placeholder="225000"
                                       class="w-full border-0 bg-transparent p-0 text-xs font-bold text-mauve outline-none"
                                       required>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl bg-white p-3 shadow-sm">
                        <label for="new_insp_desc" class="block text-[11px] text-muted">Deskripsi Produk / Kreasi (Opsional)</label>
                        <textarea id="new_insp_desc"
                                  name="description"
                                  rows="2"
                                  placeholder="Detail bunga, warna wrapping, atau keunikan buket..."
                                  class="mt-1 w-full border-0 bg-transparent p-0 text-xs text-ink outline-none">{{ old('description') }}</textarea>
                    </div>

                    <button type="submit"
                            class="w-full rounded-full bg-mauve py-2.5 text-xs font-semibold text-white transition hover:bg-mauvedark">
                        + Simpan ke Galeri Inspirasi
                    </button>
                </form>

                <!-- TAB 2: PILIH DARI PRODUK KATALOG YANG SUDAH ADA -->
                <div x-cloak x-show="addTab === 'catalog'" class="space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-bold text-mauve">+ Pilih dari Produk Katalog yang Sudah Ada</p>
                        <input type="text"
                               x-model="inspSearch"
                               placeholder="Cari produk katalog..."
                               class="w-full rounded-full border border-pink-100 bg-white px-3.5 py-1.5 text-xs text-ink outline-none focus:border-mauve sm:w-48">
                    </div>

                    @if($catalogProducts->isEmpty())
                        <div class="rounded-xl bg-white p-4 text-center text-xs text-muted">
                            Belum ada produk di katalog. Tambahkan produk dulu di menu <strong>Produk</strong>.
                        </div>
                    @else
                        <div class="max-h-72 space-y-2 overflow-y-auto pr-1">
                            @foreach($catalogProducts as $prod)
                                @php
                                    $vHarga = ($varianHargaMap[$prod->id_produk] ?? null) ?: \App\Support\ProdukVarianHarga::getForProduk($prod);
                                    $minP = \App\Support\ProdukVarianHarga::minPrice($vHarga);
                                    $isAdded = in_array((int) $prod->id_produk, $existingInspProductIds, true)
                                        || in_array('prod-' . $prod->id_produk, $existingInspIds, true);
                                    $searchKey = strtolower(($prod->nama_produk ?? '') . ' ' . ($prod->kategori->nama_kategori ?? ''));
                                @endphp
                                <div class="flex items-center justify-between gap-3 rounded-xl bg-white p-2.5 shadow-sm"
                                     x-show="inspSearch.trim() === '' || @js($searchKey).includes(inspSearch.trim().toLowerCase())">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <div class="h-12 w-12 shrink-0 overflow-hidden rounded-xl bg-pinksoft">
                                            @if($prod->gambar)
                                                <img src="{{ asset($prod->gambar) }}"
                                                     alt="{{ $prod->nama_produk }}"
                                                     class="h-full w-full object-cover">
                                            @else
                                                <div class="flex h-full w-full items-center justify-center text-xs font-bold text-mauve">TAC</div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-bold text-ink">{{ $prod->nama_produk }}</p>
                                            <p class="text-[11px] font-semibold text-mauve">
                                                Mulai Rp {{ number_format($minP, 0, ',', '.') }}
                                                @if($prod->kategori)
                                                    <span class="font-normal text-muted">• {{ $prod->kategori->nama_kategori }}</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    @if($isAdded)
                                        <span class="shrink-0 rounded-full bg-sage px-3 py-1.5 text-[11px] font-semibold text-sageDark">
                                            ✓ Sudah di Galeri
                                        </span>
                                    @else
                                        <form action="{{ route('admin.custom.inspirasi.store') }}" method="POST" class="shrink-0">
                                            @csrf
                                            <input type="hidden" name="id_produk" value="{{ $prod->id_produk }}">
                                            <button type="submit"
                                                    class="rounded-full bg-mauve px-3.5 py-1.5 text-[11px] font-semibold text-white transition hover:bg-mauvedark">
                                                + Tambahkan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- MODAL EDIT GAMBAR, DETAIL & DESKRIPSI INSPIRASI -->
            <div x-cloak
                 x-show="editModalOpen"
                 @keydown.escape.window="editModalOpen = false"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs">
                <div @click.outside="editModalOpen = false"
                     class="max-h-[90vh] w-full max-w-md overflow-y-auto rounded-[28px] border border-pink-100 bg-white p-5 shadow-2xl sm:p-6">
                    <div class="mb-4 flex items-center justify-between gap-2">
                        <h3 class="font-serif text-lg font-bold text-ink">Edit Gambar &amp; Deskripsi</h3>
                        <button type="button"
                                @click="editModalOpen = false"
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-pinksoft text-mauve hover:bg-pink-100">
                            ✕
                        </button>
                    </div>

                    <form :action="editItem.updateUrl"
                          method="POST"
                          enctype="multipart/form-data"
                          class="space-y-3.5">
                        @csrf

                        <div class="overflow-hidden rounded-2xl border border-pink-100 bg-blush p-2">
                            <img :src="editPreview"
                                 alt="Preview Gambar Inspirasi"
                                 class="h-44 w-full rounded-xl object-cover">

                            <input type="file"
                                   name="image"
                                   accept="image/*"
                                   x-ref="editImageInput"
                                   @change="const f = $event.target.files[0]; if (f) { const r = new FileReader(); r.onload = e => editPreview = e.target.result; r.readAsDataURL(f); }"
                                   class="hidden">

                            <button type="button"
                                    @click="$refs.editImageInput.click()"
                                    class="mt-2 flex w-full items-center justify-center gap-1.5 rounded-full bg-white py-2 text-xs font-semibold text-mauve shadow-sm transition hover:bg-pinksoft">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                                    <circle cx="8.5" cy="9.5" r="1.5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5-6 6-2-2-5 5"/>
                                </svg>
                                <span>Ganti Gambar</span>
                            </button>
                        </div>

                        <div class="rounded-xl bg-pinksoft/60 p-3">
                            <label class="block text-[11px] font-semibold text-muted">Nama / Jenis Produk *</label>
                            <input type="text"
                                   name="title"
                                   x-model="editItem.title"
                                   class="mt-1 w-full rounded-lg bg-white px-3 py-2 text-xs font-bold text-ink outline-none focus:ring-1 focus:ring-mauve"
                                   required>
                        </div>

                        <div class="rounded-xl bg-pinksoft/60 p-3">
                            <label class="block text-[11px] font-semibold text-muted">Harga Referensi *</label>
                            <div class="mt-1 flex items-center gap-1.5 rounded-lg bg-white px-3 py-2">
                                <span class="text-xs font-bold text-mauve">Rp</span>
                                <input type="number"
                                       name="price"
                                       min="0"
                                       x-model="editItem.price"
                                       class="w-full border-0 bg-transparent p-0 text-xs font-bold text-mauve outline-none"
                                       required>
                            </div>
                        </div>

                        <div class="rounded-xl bg-pinksoft/60 p-3">
                            <label class="block text-[11px] font-semibold text-muted">Deskripsi</label>
                            <textarea name="description"
                                      rows="3"
                                      x-model="editItem.description"
                                      placeholder="Tambahkan deskripsi detail buket atau kreasi..."
                                      class="mt-1 w-full rounded-lg bg-white px-3 py-2 text-xs text-ink outline-none focus:ring-1 focus:ring-mauve"></textarea>
                        </div>

                        <div class="flex gap-2.5 pt-1">
                            <button type="button"
                                    @click="editModalOpen = false"
                                    class="rounded-full bg-pinksoft px-5 py-2.5 text-xs font-semibold text-mauve hover:bg-pink-100">
                                Batal
                            </button>
                            <button type="submit"
                                    class="flex-1 rounded-full bg-mauve py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-mauvedark">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

    </div>
@endsection

@push('scripts')
<script>
    function customAdminEditor(initialConfig) {
        return {
            data: JSON.parse(JSON.stringify(initialConfig)),
            addCategory() {
                this.data.categories.push({
                    name: '',
                    description: '',
                    icon: 'fa-fan',
                    active: true,
                });
            },
            addSize() {
                this.data.sizes.push({
                    name: '',
                    description: '',
                    favorite: false,
                    active: true,
                    is_custom: false,
                });
            },
            setFavoriteSize(activeIdx) {
                this.data.sizes.forEach((s, i) => {
                    s.favorite = (i === activeIdx);
                });
            },
            addColor() {
                this.data.colors.push({
                    name: '',
                    label: '',
                    hex: '#d77d91',
                    active: true,
                });
            },
            addWrapping() {
                this.data.wrappings.push({
                    name: '',
                    active: true,
                });
            },
            addRibbon() {
                this.data.ribbons.push({
                    name: '',
                    active: true,
                });
            },
            addBudget() {
                this.data.budgets.push({
                    label: 'Rp 300k - 400k',
                    min: 300000,
                    max: 400000,
                    active: true,
                });
            },
            addTheme() {
                this.data.themes.push({
                    name: '',
                    emoji: '🌸',
                    active: true,
                });
            },
            removeItem(key, idx) {
                if (this.data[key].length <= 1) {
                    alert('Minimal harus ada 1 pilihan aktif.');
                    return;
                }
                this.data[key].splice(idx, 1);
            },
            syncJson() {
                this.$refs.configJsonInput.value = JSON.stringify(this.data);
            }
        };
    }
</script>
@endpush
