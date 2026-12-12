@extends('admin.layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <!-- HEADER HALAMAN -->
        <div>
            <a href="{{ route('admin.pesanan.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-mauve hover:underline">
                ← Kembali ke Daftar Pesanan
            </a>

            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h1 class="font-serif text-3xl font-bold text-ink">Verifikasi Pembayaran</h1>
                <span class="rounded-full px-3.5 py-1 text-xs font-semibold {{ ($pesanan['status_pembayaran'] ?? '') === 'Terverifikasi' ? 'bg-sage text-sageDark' : 'bg-pink-100 text-mauvedark' }}">
                    {{ $pesanan['status_pembayaran'] ?? 'Menunggu verifikasi' }}
                </span>
            </div>
            <p class="mt-1 text-sm text-muted">Periksa detail transfer dan cocokkan dengan ringkasan pesanan pelanggan.</p>
        </div>

        <!-- INFORMASI PEMBAYARAN -->
        <section class="rounded-[28px] border border-pink-100 bg-white p-6 shadow-sm md:p-7">
            <h2 class="mb-5 font-serif text-xl font-bold text-ink">Informasi Pembayaran</h2>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-blush px-4 py-3.5">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-muted">Nomor Pesanan</p>
                    <p class="mt-1 text-sm font-bold text-ink">#{{ $pesanan['kode'] ?? 'ORD-240524-001' }}</p>
                </div>

                <div class="rounded-2xl bg-blush px-4 py-3.5">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-muted">Metode Pembayaran</p>
                    <p class="mt-1 text-sm font-semibold text-ink">{{ $pesanan['metode_pembayaran'] ?? 'Transfer Bank (No. Rek)' }}</p>
                </div>

                <div class="rounded-2xl bg-blush px-4 py-3.5">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-muted">Total Pembayaran</p>
                    <p class="mt-1 font-serif text-lg font-bold text-mauve">
                        Rp {{ number_format($pesanan['harga'] ?? 400000, 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-2xl bg-blush px-4 py-3.5">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-muted">Status Pembayaran</p>
                    <p class="mt-1 text-sm font-bold text-mauve">{{ $pesanan['status_pembayaran'] ?? 'Menunggu verifikasi' }}</p>
                </div>
            </div>
        </section>

        <!-- BUKTI PEMBAYARAN -->
        <section class="rounded-[28px] border border-pink-100 bg-white p-6 shadow-sm md:p-7">
            <h2 class="mb-5 font-serif text-xl font-bold text-ink">Bukti Pembayaran</h2>

            <div class="rounded-2xl bg-blush p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-sm font-bold text-ink">
                        Bukti transfer dari {{ $pesanan['metode_pembayaran'] ?? 'Bank BCA' }}
                    </p>
                    <span class="rounded-full bg-sage px-3 py-1 text-[11px] font-semibold text-sageDark">
                        Sudah diunggah
                    </span>
                </div>

                <p class="mt-1 text-xs text-muted">
                    Diunggah pada {{ $pesanan['tanggal'] ?? '24 Mei 2025' }} • {{ $pesanan['waktu_transfer'] ?? '09:42 WIB' }}
                </p>

                <div class="my-4 flex h-56 w-full items-center justify-center overflow-hidden rounded-2xl border border-pink-100 bg-pinksoft/70 text-sm text-muted">
                    @if(!empty($pesanan['bukti_pembayaran']))
                        @if(str_ends_with(strtolower($pesanan['bukti_pembayaran']), '.pdf'))
                            <a href="{{ asset($pesanan['bukti_pembayaran']) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="rounded-full bg-mauve px-5 py-2.5 text-xs font-semibold text-white hover:bg-mauvedark">
                                Lihat File Bukti Transfer (PDF)
                            </a>
                        @else
                            <img src="{{ asset($pesanan['bukti_pembayaran']) }}" alt="Bukti Transfer" class="h-full w-full object-contain">
                        @endif
                    @else
                        <span>Belum ada gambar bukti transfer</span>
                    @endif
                </div>

                <div class="space-y-2.5 border-t border-pink-100 pt-4 text-sm">
                    <div class="flex flex-wrap justify-between gap-1 sm:gap-3">
                        <span class="text-muted">Bank / Channel asal</span>
                        <strong class="break-words text-right text-ink">{{ $pesanan['rekening'] ?? '-' }}</strong>
                    </div>
                    <div class="flex flex-wrap justify-between gap-1 sm:gap-3">
                        <span class="text-muted">Nama pengirim</span>
                        <strong class="break-words text-right text-ink">{{ $pesanan['nama_pengirim'] ?? $pesanan['pelanggan'] ?? '-' }}</strong>
                    </div>
                    <div class="flex flex-wrap justify-between gap-1 sm:gap-3">
                        <span class="text-muted">Tanggal transfer</span>
                        <strong class="text-right text-ink">{{ $pesanan['waktu_transfer'] ?? '-' }}</strong>
                    </div>
                </div>
            </div>

            <div class="mt-4 rounded-2xl border border-pink-100 bg-pinksoft/50 p-4 text-xs leading-5 text-muted">
                <strong class="text-mauve">Periksa sebelum verifikasi</strong>
                <p class="mt-1">
                    Pastikan nominal, nama pengirim, dan waktu transfer sesuai dengan pesanan sebelum melakukan verifikasi.
                </p>
            </div>
        </section>

        <!-- RINGKASAN PESANAN -->
        <section class="rounded-[28px] border border-pink-100 bg-white p-6 shadow-sm md:p-7">
            <h2 class="mb-5 font-serif text-xl font-bold text-ink">Ringkasan Pesanan</h2>

            <div class="flex flex-wrap items-start gap-3 border-b border-pink-100 pb-4 sm:flex-nowrap sm:items-center sm:gap-4">
                @if(!empty($pesanan['gambar']))
                    <img src="{{ asset($pesanan['gambar']) }}"
                         alt="{{ $pesanan['produk'] ?? 'Produk' }}"
                         onerror="this.style.display='none'"
                         class="h-16 w-16 shrink-0 rounded-2xl bg-pinksoft object-cover sm:h-20 sm:w-20">
                @endif

                <div class="min-w-0 flex-1">
                    <h3 class="font-serif text-base font-bold text-ink">
                        {{ $pesanan['produk'] ?? 'Sweet Pink Rose Harmony' }}
                    </h3>
                    <p class="mt-1 text-xs leading-5 text-muted">
                        {{ $pesanan['deskripsi'] ?? 'Medium • Soft Pink Wrapping' }}
                    </p>
                    @if(!empty($pesanan['rincian_item']))
                        <div class="mt-1.5 flex flex-wrap gap-1">
                            @foreach($pesanan['rincian_item'] as $rincian)
                                <span class="inline-block rounded-full bg-pinksoft px-2.5 py-0.5 text-[11px] font-semibold text-mauve">
                                    {{ $rincian }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                    @if(!empty($pesanan['kartu']))
                        <p class="mt-2 whitespace-pre-line text-xs italic text-mauve">
                            ✉ {{ $pesanan['jenis_kartu'] ?? 'Kartu Ucapan' }}: “{{ $pesanan['kartu'] }}”
                        </p>
                    @endif
                </div>

                <p class="shrink-0 text-sm font-bold text-mauve">
                    Rp {{ number_format($pesanan['harga'] ?? 400000, 0, ',', '.') }}
                </p>
            </div>

            <div class="mt-4 space-y-2.5 text-sm">
                <div class="flex justify-between text-muted">
                    <span>Subtotal Produk (1)</span>
                    <span>Rp {{ number_format($pesanan['harga'] ?? 400000, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-baseline justify-between border-t border-pink-50 pt-3">
                    <span class="font-bold text-ink">Total Pembayaran</span>
                    <strong class="font-serif text-xl font-bold text-mauve">
                        Rp {{ number_format($pesanan['harga'] ?? 400000, 0, ',', '.') }}
                    </strong>
                </div>
            </div>
        </section>

        <!-- AKSI VERIFIKASI -->
        <section class="rounded-[28px] border border-pink-100 bg-white p-6 shadow-sm md:p-7">
            <h2 class="mb-4 font-serif text-xl font-bold text-ink">Konfirmasi Verifikasi</h2>

            <div class="mb-5 rounded-2xl bg-blush p-4 text-xs leading-5 text-muted sm:text-sm">
                <strong class="text-ink">Apakah bukti pembayaran sudah sesuai?</strong>
                <p class="mt-1">
                    Pilih terima jika nominal, nama pengirim, dan waktu transfer cocok dengan pesanan. Pilih tolak jika ada ketidaksesuaian.
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                @if(($pesanan['status_pembayaran'] ?? '') !== 'Terverifikasi')
                    <form action="{{ route('admin.pesanan.terima', $pesanan['kode']) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-full bg-mauve py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-mauvedark">
                            Terima Pembayaran
                        </button>
                    </form>

                    <form action="{{ route('admin.pesanan.tolak', $pesanan['kode']) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')"
                          class="flex-1">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-full border border-pink-200 bg-white py-3.5 text-sm font-semibold text-mauve transition hover:bg-pinksoft">
                            Tolak Pembayaran
                        </button>
                    </form>
                @elseif(($pesanan['status'] ?? '') !== 'Selesai')
                    <form action="{{ route('admin.pesanan.selesai', $pesanan['kode']) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-full bg-[#4E614B] py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#3f503c]">
                            Tandai Pesanan Selesai
                        </button>
                    </form>
                @else
                    <div class="w-full rounded-2xl bg-sage/60 py-3 text-center text-sm font-semibold text-sageDark">
                        ✓ Pesanan ini telah diverifikasi dan selesai.
                    </div>
                @endif
            </div>

            <p class="mt-4 text-center text-xs text-muted">
                Garansi Hasil Segar &amp; Pengerjaan Tepat Waktu atau Dana Kembali
            </p>
        </section>
    </div>
@endsection
