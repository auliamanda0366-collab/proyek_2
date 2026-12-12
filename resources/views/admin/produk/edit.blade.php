@extends('admin.layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <div class="mx-auto max-w-2xl space-y-5"
         x-data="{
            nama: @js(old('nama_produk', $produk->nama_produk)),
            isVisible: @js(old('status_produk', $produk->status_produk) === 'tersedia'),
            previewUrl: @js($produk->gambar ? asset($produk->gambar) : ''),
            zoomOpen: false,
            handleFile(event) {
                const file = event.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = (e) => { this.previewUrl = e.target.result; };
                reader.readAsDataURL(file);
            },
            clearFile() {
                this.previewUrl = @js($produk->gambar ? asset($produk->gambar) : '');
                if (this.$refs.gambarInput) {
                    this.$refs.gambarInput.value = '';
                }
            }
         }">

        <!-- BACK & HEADING -->
        <section>
            <a href="{{ route('admin.produk.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-ink transition hover:text-mauve">
                <span>←</span>
                <span>Kembali ke Daftar Produk</span>
            </a>
            <h1 class="mt-2 font-serif text-3xl font-bold text-ink md:text-4xl">Edit Produk</h1>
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

        <form action="{{ route('admin.produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- CARD 1: FOTO PRODUK BUKET -->
            <section class="rounded-[28px] border border-pink-100/80 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-4 flex items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <circle cx="8.5" cy="9.5" r="1.5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5-6 6-2-2-5 5"/>
                        </svg>
                        <h2 class="text-base font-bold text-ink">Foto Produk Buket</h2>
                    </div>

                    <button type="button"
                            @click="$refs.gambarInput.click()"
                            class="rounded-full bg-pinksoft px-3.5 py-1.5 text-xs font-semibold text-mauve transition hover:bg-pink-100">
                        <span x-text="previewUrl ? 'Ganti Foto' : '+ Pilih Foto'">Ganti Foto</span>
                    </button>
                </div>

                <input type="file" name="gambar" accept="image/*" x-ref="gambarInput" @change="handleFile($event)" class="hidden">

                <!-- AREA FOTO PRODUK (1 FOTO) -->
                <div class="relative aspect-square w-full overflow-hidden rounded-2xl bg-pinksoft/70 sm:aspect-[4/3]">
                    <span class="absolute left-3.5 top-3.5 z-10 inline-flex items-center gap-1.5 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-ink shadow-sm">
                        <span class="text-mauve">★</span> Foto Produk
                    </span>

                    <template x-if="previewUrl">
                        <img :src="previewUrl" alt="{{ $produk->nama_produk }}" class="h-full w-full object-cover">
                    </template>

                    <template x-if="!previewUrl">
                        <button type="button"
                                @click="$refs.gambarInput.click()"
                                class="flex h-full w-full flex-col items-center justify-center gap-2 text-mauve/70 transition hover:bg-pinksoft">
                            <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <rect x="3" y="4" width="18" height="16" rx="2"/>
                                <path stroke-linecap="round" d="M12 9v6M9 12h6"/>
                            </svg>
                            <span class="text-xs font-semibold">Klik untuk pilih 1 foto produk</span>
                        </button>
                    </template>

                    <!-- FLOATING ACTION PILL -->
                    <div class="absolute bottom-3.5 left-1/2 z-10 flex w-[92%] max-w-md -translate-x-1/2 items-center gap-2 rounded-full bg-white/95 p-2 shadow-lg backdrop-blur">
                        <button type="button"
                                @click="clearFile()"
                                title="Reset Pilihan Foto"
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-50 text-red-500 transition hover:bg-red-100">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/>
                            </svg>
                        </button>

                        <button type="button"
                                @click="if (previewUrl) zoomOpen = true; else $refs.gambarInput.click();"
                                title="Pratinjau Foto"
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-pinksoft text-ink transition hover:bg-pink-100">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.9">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>

                        <button type="submit"
                                class="flex flex-1 items-center justify-center gap-2 rounded-full bg-mauve px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-mauvedark sm:text-sm">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                            </svg>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </div>

                <!-- REKOMENDASI -->
                <div class="mt-4 flex items-start gap-2.5 rounded-2xl bg-pinksoft/60 p-3.5 text-xs leading-5 text-muted">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 18h6m-5 3h4M12 3a6 6 0 0 0-3 11.2V16h6v-1.8A6 6 0 0 0 12 3z"/>
                    </svg>
                    <span>Biarkan foto tidak berubah jika tidak ingin mengganti foto produk buket.</span>
                </div>
            </section>

            <!-- CARD 2: INFORMASI DASAR PRODUK -->
            <section class="rounded-[28px] border border-pink-100/80 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-5 flex items-center gap-2.5">
                    <svg class="h-5 w-5 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16z"/>
                    </svg>
                    <h2 class="text-base font-bold text-ink">Informasi Dasar Produk</h2>
                </div>

                <div class="space-y-4">
                    <div>
                        <div class="mb-1.5 flex items-center justify-between text-xs font-semibold">
                            <label for="nama_produk" class="text-ink">Nama Produk Buket <span class="text-red-500">*</span></label>
                            <span class="text-muted" x-text="nama.length + ' / 60'">0 / 60</span>
                        </div>
                        <input type="text"
                               id="nama_produk"
                               name="nama_produk"
                               x-model="nama"
                               maxlength="60"
                               class="w-full rounded-2xl border border-transparent bg-pinksoft/60 px-4 py-3.5 text-sm text-ink outline-none transition focus:border-mauve focus:bg-white"
                               required>
                    </div>

                    <div>
                        <label for="id_kategori" class="mb-1.5 block text-xs font-semibold text-ink">
                            Kategori Buket <span class="text-red-500">*</span>
                        </label>
                        <select id="id_kategori"
                                name="id_kategori"
                                class="w-full rounded-2xl border border-transparent bg-pinksoft/60 px-4 py-3.5 text-sm text-ink outline-none transition focus:border-mauve focus:bg-white"
                                required>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id_kategori }}"
                                    {{ old('id_kategori', $produk->id_kategori) == $kat->id_kategori ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="deskripsi_produk" class="mb-1.5 block text-xs font-semibold text-ink">
                            Deskripsi Buket
                        </label>
                        <textarea id="deskripsi_produk"
                                  name="deskripsi_produk"
                                  rows="3"
                                  class="w-full rounded-2xl border border-transparent bg-pinksoft/60 px-4 py-3 text-sm text-ink outline-none transition focus:border-mauve focus:bg-white">{{ old('deskripsi_produk', $produk->deskripsi_produk) }}</textarea>
                    </div>
                </div>
            </section>

            <!-- CARD 3: VARIAN UKURAN & HARGA JUAL -->
            <section class="rounded-[28px] border border-pink-100/80 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-2 flex items-center gap-2.5">
                    <svg class="h-5 w-5 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8z"/>
                        <circle cx="7" cy="7" r="1.5"/>
                    </svg>
                    <h2 class="text-base font-bold text-ink">Varian Ukuran &amp; Harga Jual</h2>
                </div>
                <p class="mb-5 text-xs text-muted">
                    Atur harga jual untuk ketiga ukuran produk katalog (<strong>Small</strong>, <strong>Medium</strong>, dan <strong>Large</strong>). Harga ini langsung tampil untuk pilihan ukuran di sisi pelanggan.
                </p>

                @php
                    $hargaSmall = old('harga_small', $hargaUkuran['small'] ?? (int) $produk->harga_produk);
                    $hargaMedium = old('harga_medium', $hargaUkuran['medium'] ?? (int) $produk->harga_produk);
                    $hargaLarge = old('harga_large', $hargaUkuran['large'] ?? (int) $produk->harga_produk);
                @endphp

                <div class="space-y-4">
                    <!-- SMALL -->
                    <div class="rounded-2xl bg-pinksoft/60 p-4">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-sageDark"></span>
                            <span class="text-sm font-bold text-ink">Small <span class="text-red-500">*</span></span>
                        </div>

                        <div class="mt-3 rounded-xl bg-white p-3.5 shadow-sm">
                            <label for="harga_small" class="block text-xs text-muted">Harga Jual Konsumen</label>
                            <div class="mt-1 flex items-center gap-1.5">
                                <span class="text-base font-bold text-mauve">Rp</span>
                                <input type="number"
                                       id="harga_small"
                                       name="harga_small"
                                       value="{{ $hargaSmall }}"
                                       min="0"
                                       placeholder="55000"
                                       class="w-full border-0 bg-transparent p-0 text-lg font-bold text-mauve placeholder:text-mauve/40 outline-none"
                                       required>
                            </div>
                        </div>
                    </div>

                    <!-- MEDIUM -->
                    <div class="rounded-2xl bg-pinksoft/60 p-4">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-mauve"></span>
                            <span class="text-sm font-bold text-ink">Medium <span class="text-red-500">*</span></span>
                        </div>

                        <div class="mt-3 rounded-xl bg-white p-3.5 shadow-sm">
                            <label for="harga_medium" class="block text-xs text-muted">Harga Jual Konsumen</label>
                            <div class="mt-1 flex items-center gap-1.5">
                                <span class="text-base font-bold text-mauve">Rp</span>
                                <input type="number"
                                       id="harga_medium"
                                       name="harga_medium"
                                       value="{{ $hargaMedium }}"
                                       min="0"
                                       placeholder="112000"
                                       class="w-full border-0 bg-transparent p-0 text-lg font-bold text-mauve placeholder:text-mauve/40 outline-none"
                                       required>
                            </div>
                        </div>
                    </div>

                    <!-- LARGE -->
                    <div class="rounded-2xl bg-pinksoft/60 p-4">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-pinkmain"></span>
                            <span class="text-sm font-bold text-ink">Large <span class="text-red-500">*</span></span>
                        </div>

                        <div class="mt-3 rounded-xl bg-white p-3.5 shadow-sm">
                            <label for="harga_large" class="block text-xs text-muted">Harga Jual Konsumen</label>
                            <div class="mt-1 flex items-center gap-1.5">
                                <span class="text-base font-bold text-mauve">Rp</span>
                                <input type="number"
                                       id="harga_large"
                                       name="harga_large"
                                       value="{{ $hargaLarge }}"
                                       min="0"
                                       placeholder="285000"
                                       class="w-full border-0 bg-transparent p-0 text-lg font-bold text-mauve placeholder:text-mauve/40 outline-none"
                                       required>
                            </div>
                        </div>
                    </div>

                    <!-- TOGGLE TAMPILKAN UNTUK USER -->
                    <input type="hidden" name="status_produk" :value="isVisible ? 'tersedia' : 'habis'">
                    <div class="flex items-center justify-between gap-3 rounded-2xl bg-pinksoft/60 px-4 py-3.5">
                        <div>
                            <p class="text-xs font-bold text-ink">Tampilkan untuk Pelanggan</p>
                            <p class="text-[11px] text-muted" x-text="isVisible ? 'Produk tampil dan bisa dipesan user' : 'Produk disembunyikan dari katalog user'"></p>
                        </div>
                        <button type="button"
                                role="switch"
                                :aria-checked="isVisible ? 'true' : 'false'"
                                @click="isVisible = !isVisible"
                                class="relative inline-flex h-7 w-12 shrink-0 items-center rounded-full transition"
                                :class="isVisible ? 'bg-mauve' : 'bg-pink-200'">
                            <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition"
                                  :class="isVisible ? 'translate-x-6' : 'translate-x-1'"></span>
                        </button>
                    </div>
                </div>
            </section>

            <!-- TOMBOL SIMPAN BAWAH -->
            <div class="flex gap-3">
                <a href="{{ route('admin.produk.index') }}"
                   class="rounded-full bg-pinksoft px-6 py-3.5 text-sm font-semibold text-mauve transition hover:bg-pink-100">
                    Batal
                </a>
                <button type="submit"
                        class="flex-1 rounded-full bg-mauve py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-mauvedark">
                    Simpan Perubahan
                </button>
            </div>
        </form>

        <!-- MODAL PRATINJAU GAMBAR -->
        <div x-cloak x-show="zoomOpen"
             @click="zoomOpen = false"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4">
            <img :src="previewUrl" alt="Pratinjau Penuh" class="max-h-[85vh] max-w-full rounded-2xl object-contain shadow-2xl">
        </div>
    </div>
@endsection
