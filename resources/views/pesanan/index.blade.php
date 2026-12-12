<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Status & Riwayat Pesanan | TAC Floristry</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pesanan.css') }}">
</head>

<body>
@php
    $allOrders = $pesanans ?? collect();

    $classify = function ($pesanan) {
        $raw = strtolower(trim((string) ($pesanan->status_pesanan ?? 'menunggu_konfirmasi')));
        if (str_contains($raw, 'batal')) {
            return 'dibatalkan';
        }
        if (str_contains($raw, 'selesai')) {
            return 'selesai';
        }
        return 'diproses';
    };

    $activeOrders = $allOrders->filter(fn ($p) => $classify($p) === 'diproses')->values();
    $doneOrders = $allOrders->filter(fn ($p) => $classify($p) === 'selesai')->values();
    $cancelOrders = $allOrders->filter(fn ($p) => $classify($p) === 'dibatalkan')->values();
    $pastOrders = $allOrders->filter(fn ($p) => $classify($p) !== 'diproses')->values();

    $storeWaRaw = preg_replace('/\D+/', '', (string) (\App\Support\StoreProfileConfig::load()['store_whatsapp'] ?? '6289661159171'));
    if (str_starts_with($storeWaRaw, '0')) {
        $storeWaRaw = '62' . substr($storeWaRaw, 1);
    }
    $adminWaNumber = $storeWaRaw !== '' ? $storeWaRaw : '6289661159171';
@endphp

<div class="container">

    <!-- HEADER GLOBAL (DENGAN IKON KERANJANG) -->
    @include('components.header', ['showCart' => true])

    <main class="orders-page">

        @if(session('success'))
            <div class="orders-alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- JUDUL HALAMAN -->
        <section class="orders-hero">
            <div>
                <h1>Status &amp; Riwayat Pesanan</h1>
                <p>Pantau karya buket pesananmu secara real-time</p>
            </div>
            <a href="#riwayat-pesanan" class="orders-history-btn" title="Lihat Riwayat Pesanan">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </a>
        </section>

        <!-- PENCARIAN -->
        <section class="orders-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text"
                   id="orderSearchInput"
                   placeholder="Cari no. pesanan atau nama produk...">
        </section>

        <!-- TAB FILTER STATUS -->
        <section class="orders-tabs" role="tablist">
            <button type="button" class="order-tab {{ $activeOrders->isEmpty() ? 'active' : '' }}" data-filter="semua">
                Semua
            </button>
            <button type="button" class="order-tab {{ $activeOrders->isNotEmpty() ? 'active' : '' }}" data-filter="diproses">
                Diproses
                @if($activeOrders->count() > 0)
                    <span class="tab-badge badge-process">{{ $activeOrders->count() }}</span>
                @endif
            </button>
            <button type="button" class="order-tab" data-filter="selesai">
                Selesai
                @if($doneOrders->count() > 0)
                    <span class="tab-badge badge-done">{{ $doneOrders->count() }}</span>
                @endif
            </button>
            <button type="button" class="order-tab" data-filter="dibatalkan">
                Dibatalkan
            </button>
        </section>

        <!-- PESANAN SEDANG AKTIF -->
        @if($activeOrders->isNotEmpty())
            <section id="activeOrdersSection">
                <div class="orders-section-bar">
                    <span class="active-indicator">
                        <span class="active-dot"></span>
                        Pesanan Sedang Aktif
                    </span>
                    <span class="update-label">
                        Update: {{ $activeOrders->first()->updated_at?->diffForHumans() ?? 'Baru saja' }}
                    </span>
                </div>

                @foreach($activeOrders as $pesanan)
                    @php
                        $kode = 'BLM-' . ($pesanan->created_at ? $pesanan->created_at->format('Ymd') : date('Ymd')) . '-' . str_pad((string) $pesanan->id_pesanan, 2, '0', STR_PAD_LEFT);
                        $rawStatus = strtolower((string) ($pesanan->status_pesanan ?? 'menunggu_konfirmasi'));
                        $payStatusRaw = strtolower((string) ($pesanan->pembayaran?->status_pembayaran ?? ''));

                        $isPaid = (str_contains($payStatusRaw, 'terverifikasi') || str_contains($payStatusRaw, 'lunas'))
                            && !str_contains($payStatusRaw, 'menunggu')
                            && !str_contains($payStatusRaw, 'tolak');

                        $isMaking = $isPaid && (
                            str_contains($rawStatus, 'dibuat')
                            || str_contains($rawStatus, 'dirangkai')
                            || str_contains($rawStatus, 'proses')
                            || str_contains($rawStatus, 'kirim')
                        );

                        $statusLabel = match (true) {
                            str_contains($payStatusRaw, 'bukti') || str_contains($rawStatus, 'menunggu pembayaran') => 'Menunggu Pembayaran',
                            !$isPaid => 'Pesanan Diterima',
                            str_contains($rawStatus, 'kirim') || str_contains($rawStatus, 'siap') => 'Siap / Dikirim',
                            default => 'Sedang Dibuat',
                        };

                        $firstDetail = $pesanan->detailPesanan?->first();
                        $firstProduk = $firstDetail?->produk;
                        $produkNama = $firstProduk?->nama_produk ?? 'Pesanan Buket TAC Floristry';
                        $kategoriNama = $firstProduk?->kategori?->nama_kategori ?? 'Fresh Flowers';
                        $gambarProduk = $firstProduk?->gambar;
                        $extraCount = max(0, ($pesanan->detailPesanan?->count() ?? 0) - 1);

                        $totalBayar = ($pesanan->pembayaran && $pesanan->pembayaran->jumlah_pembayaran)
                            ? (float) $pesanan->pembayaran->jumlah_pembayaran
                            : (float) ($pesanan->detailPesanan?->sum('subtotal') ?? 0);

                        $metodeBayar = $pesanan->pembayaran?->metode_pembayaran ?? 'Transfer Bank';
                        $statusBayar = $pesanan->pembayaran?->status_pembayaran ?? ($isPaid ? 'Terverifikasi' : 'Menunggu Verifikasi');
                        $waText = urlencode("Halo Admin TAC Floristry, saya ingin menanyakan pesanan #{$kode} ({$produkNama}).");
                    @endphp

                    <article class="order-status-card order-filter-item"
                             data-status="diproses"
                             data-search="{{ strtolower($kode . ' ' . $produkNama . ' ' . ($pesanan->catatan_custom ?? '')) }}">

                        <!-- HEAD -->
                        <div class="order-card-head">
                            <div>
                                <p class="order-num-label">Nomor Pesanan</p>
                                <h2 class="order-num-code">#{{ $kode }}</h2>
                            </div>
                            <div class="order-head-right">
                                <span class="order-pill">
                                    <i class="fa-solid fa-spa"></i>
                                    {{ $statusLabel }}
                                </span>
                                <span class="order-time-text">
                                    {{ $pesanan->created_at?->format('d M Y, H:i') ?? 'Hari ini' }} WIB
                                </span>
                            </div>
                        </div>

                        <!-- TIMELINE PROGRES -->
                        <div class="timeline-box">
                            <div class="timeline-head">
                                <span class="timeline-title">
                                    <i class="fa-solid fa-route"></i>
                                    Progres Pembuatan &amp; Pengiriman
                                </span>
                                <span class="timeline-est">
                                    Estimasi Sameday
                                </span>
                            </div>

                            <div class="timeline-list">
                                <!-- Step 1 -->
                                <div class="timeline-step is-done">
                                    <span class="step-dot"><i class="fa-solid fa-check"></i></span>
                                    <div class="step-body">
                                        <strong>Pesanan Diterima</strong>
                                        <span>{{ $pesanan->created_at?->format('H:i') ?? '-' }} WIB • {{ str_contains($payStatusRaw, 'bukti') ? 'Menunggu upload bukti pembayaran' : 'Bukti pembayaran diterima, menunggu verifikasi admin' }}</span>
                                    </div>
                                </div>

                                <!-- Step 2 -->
                                <div class="timeline-step {{ $isPaid ? 'is-done' : 'is-pending' }}">
                                    <span class="step-dot">
                                        @if($isPaid)
                                            <i class="fa-solid fa-check"></i>
                                        @endif
                                    </span>
                                    <div class="step-body">
                                        <strong>Pembayaran Dikonfirmasi</strong>
                                        <span>{{ $isPaid ? 'Pembayaran telah dikonfirmasi admin' : 'Menunggu konfirmasi pembayaran dari admin' }}</span>
                                    </div>
                                </div>

                                <!-- Step 3 -->
                                <div class="timeline-step {{ $isMaking ? 'is-current' : 'is-pending' }}">
                                    <span class="step-dot">
                                        @if($isMaking)
                                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                                        @endif
                                    </span>
                                    <div class="step-body">
                                        <strong>Rangkaian Buket Sedang Dibuat</strong>
                                        <span>Tim Floristry sedang merangkai bunga segar pilihan &amp; wrap ribbon.</span>
                                    </div>
                                </div>

                                <!-- Step 4 -->
                                <div class="timeline-step is-pending">
                                    <span class="step-dot"></span>
                                    <div class="step-body">
                                        <strong>Pesanan Selesai</strong>
                                        <span>Konfirmasi penerimaan dengan foto</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- RINGKASAN PRODUK -->
                        <div class="order-product-row">
                            @if($gambarProduk)
                                <img src="{{ asset($gambarProduk) }}"
                                     alt="{{ $produkNama }}"
                                     class="order-product-thumb"
                                     onerror="this.style.display='none'">
                            @else
                                <div class="order-product-placeholder">
                                    <i class="fa-solid fa-fan"></i>
                                </div>
                            @endif

                            @php
                                $parsedNote = \App\Support\OrderNoteParser::parse($pesanan->catatan_custom);
                            @endphp
                            <div class="order-product-meta">
                                <span class="order-cat-pill">{{ $kategoriNama }}</span>
                                <h3>{{ $produkNama }}{{ $extraCount > 0 ? " (+{$extraCount} lainnya)" : '' }}</h3>
                                <p class="order-product-sub">
                                    {{ !empty($parsedNote['rincian_item']) ? implode(' • ', $parsedNote['rincian_item']) : ($firstProduk?->deskripsi_produk ? \Illuminate\Support\Str::limit($firstProduk->deskripsi_produk, 45) : 'Rangkaian Spesial TAC Floristry') }}
                                </p>
                                <div class="order-product-bottom">
                                    <span class="order-qty-label">{{ $pesanan->jumlah_pesanan }} item</span>
                                    <span class="order-price-val">Rp {{ number_format($totalBayar, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- PESAN KARTU UCAPAN (TERPISAH DARI RINCIAN PRODUK) -->
                        @if(!empty($parsedNote['kartu_ucapan']))
                            <div class="order-note-box">
                                <div class="order-note-label">
                                    <i class="fa-regular fa-envelope"></i>
                                    <span>Pesan Kartu Ucapan:</span>
                                </div>
                                <p style="white-space: pre-line;">“{{ $parsedNote['kartu_ucapan'] }}”</p>
                            </div>
                        @endif

                        <!-- TOMBOL AKSI -->
                        <div class="order-btn-stack">
                            @if(str_contains(strtolower($statusBayar), 'bukti') || str_contains($rawStatus, 'menunggu pembayaran'))
                                <a href="{{ route('checkout.konfirmasi', $pesanan->id_pesanan) }}"
                                   class="order-btn-wa">
                                    <i class="fa-solid fa-upload"></i>
                                    Konfirmasi &amp; Upload Bukti Pembayaran
                                </a>
                            @else
                                <a href="https://wa.me/{{ $adminWaNumber }}?text={{ $waText }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="order-btn-wa">
                                    <i class="fa-regular fa-comment-dots"></i>
                                    Chat Admin via WhatsApp
                                </a>
                            @endif

                            <button type="button"
                                    class="order-btn-detail"
                                    onclick="openPaymentModal(this)"
                                    data-kode="#{{ $kode }}"
                                    data-status="{{ $statusLabel }}"
                                    data-produk="{{ $produkNama }}"
                                    data-qty="{{ $pesanan->jumlah_pesanan }} item"
                                    data-metode="{{ $metodeBayar }}"
                                    data-status-bayar="{{ $statusBayar }}"
                                    data-tanggal="{{ $pesanan->created_at?->format('d M Y, H:i') ?? '-' }} WIB"
                                    data-total="Rp {{ number_format($totalBayar, 0, ',', '.') }}">
                                <i class="fa-solid fa-receipt"></i>
                                Detail Rincian Pembayaran
                            </button>
                        </div>

                    </article>
                @endforeach
            </section>
        @endif

        <!-- RIWAYAT PESANAN TERDAHULU -->
        <section class="past-orders-section" id="riwayat-pesanan">
            <div class="past-orders-head">
                <h2>Riwayat Pesanan Terdahulu</h2>
                <span>{{ $pastOrders->count() }} Pesanan</span>
            </div>

            @forelse($pastOrders as $pesanan)
                @php
                    $group = $classify($pesanan);
                    $kode = 'BLM-' . ($pesanan->created_at ? $pesanan->created_at->format('Ymd') : date('Ymd')) . '-' . str_pad((string) $pesanan->id_pesanan, 2, '0', STR_PAD_LEFT);
                    $firstDetail = $pesanan->detailPesanan?->first();
                    $firstProduk = $firstDetail?->produk;
                    $produkNama = $firstProduk?->nama_produk ?? 'Pesanan Buket TAC Floristry';
                    $kategoriNama = $firstProduk?->kategori?->nama_kategori ?? 'Fresh Flowers';
                    $gambarProduk = $firstProduk?->gambar;
                    $totalBayar = ($pesanan->pembayaran && $pesanan->pembayaran->jumlah_pembayaran)
                        ? (float) $pesanan->pembayaran->jumlah_pembayaran
                        : (float) ($pesanan->detailPesanan?->sum('subtotal') ?? 0);
                    $metodeBayar = $pesanan->pembayaran?->metode_pembayaran ?? 'Transfer Bank';
                    $statusBayar = $pesanan->pembayaran?->status_pembayaran ?? ($group === 'selesai' ? 'Terverifikasi' : 'Dibatalkan');
                @endphp

                <article class="past-order-card order-filter-item"
                         data-status="{{ $group }}"
                         data-search="{{ strtolower($kode . ' ' . $produkNama . ' ' . ($pesanan->catatan_custom ?? '')) }}">

                    <div class="order-card-head" style="margin-bottom: 12px;">
                        <div>
                            <p class="order-num-label">#{{ $kode }}</p>
                            <span class="order-time-text" style="margin-top: 2px;">
                                {{ $pesanan->created_at?->format('d M Y, H:i') ?? '-' }} WIB
                            </span>
                        </div>
                        <span class="order-pill {{ $group === 'selesai' ? 'pill-done' : 'pill-cancel' }}">
                            {{ $group === 'selesai' ? 'Selesai' : 'Dibatalkan' }}
                        </span>
                    </div>

                    <div class="order-product-row" style="margin-bottom: 0;">
                        @if($gambarProduk)
                            <img src="{{ asset($gambarProduk) }}"
                                 alt="{{ $produkNama }}"
                                 class="order-product-thumb"
                                 onerror="this.style.display='none'">
                        @else
                            <div class="order-product-placeholder">
                                <i class="fa-solid fa-fan"></i>
                            </div>
                        @endif

                        <div class="order-product-meta">
                            <span class="order-cat-pill">{{ $kategoriNama }}</span>
                            <h3>{{ $produkNama }}</h3>
                            <div class="order-product-bottom">
                                <span class="order-qty-label">{{ $pesanan->jumlah_pesanan }} item</span>
                                <span class="order-price-val">Rp {{ number_format($totalBayar, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="past-order-actions">
                        <button type="button"
                                class="past-btn-outline"
                                onclick="openPaymentModal(this)"
                                data-kode="#{{ $kode }}"
                                data-status="{{ $group === 'selesai' ? 'Selesai' : 'Dibatalkan' }}"
                                data-produk="{{ $produkNama }}"
                                data-qty="{{ $pesanan->jumlah_pesanan }} item"
                                data-metode="{{ $metodeBayar }}"
                                data-status-bayar="{{ $statusBayar }}"
                                data-tanggal="{{ $pesanan->created_at?->format('d M Y, H:i') ?? '-' }} WIB"
                                data-total="Rp {{ number_format($totalBayar, 0, ',', '.') }}">
                            Rincian Pembayaran
                        </button>
                        <a href="{{ route('produk.index') }}" class="past-btn-primary">
                            Pesan Lagi
                        </a>
                    </div>
                </article>
            @empty
                @if($activeOrders->isEmpty())
                    <div class="empty-cart">
                        <i class="fa-solid fa-receipt"></i>
                        <h3>Belum ada pesanan</h3>
                        <p>Yuk, pilih buket favoritmu dan buat pesanan pertamamu di TAC Floristry!</p>
                        <a href="{{ route('produk.index') }}">Lihat Katalog</a>
                    </div>
                @else
                    <div class="past-order-card" style="text-align:center; color:#9b858a; font-size:13px;">
                        Belum ada riwayat pesanan terdahulu.
                    </div>
                @endif
            @endforelse
        </section>

        <!-- EMPTY STATE FILTER -->
        <div id="emptyFilterState" class="empty-cart" style="display:none; margin-top:16px;">
            <i class="fa-solid fa-magnifying-glass"></i>
            <h3>Pesanan tidak ditemukan</h3>
            <p>Coba ganti filter status atau kata kunci pencarianmu.</p>
        </div>

        <!-- KARTU BANTUAN PESANAN -->
        <section class="orders-help-card">
            <div class="help-icon">
                <i class="fa-solid fa-headset"></i>
            </div>
            <div class="help-text">
                <h3>Butuh Bantuan Pesanan?</h3>
                <p>Tim Floristry kami siap mendampingi tiap hari 08.00 - 21.00 WIB</p>
            </div>
            <a href="https://wa.me/{{ $adminWaNumber }}?text={{ urlencode('Halo Tim TAC Floristry, saya butuh bantuan terkait pesanan saya.') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="help-cta">
                Hubungi
            </a>
        </section>

    </main>

    <!-- BOTTOM NAVIGATION GLOBAL -->
    @include('components.bottom-nav')

</div>

<!-- MODAL DETAIL RINCIAN PEMBAYARAN -->
<div class="payment-modal" id="paymentDetailModal" onclick="if (event.target === this) closePaymentModal()">
    <div class="payment-modal-box">
        <div class="payment-modal-head">
            <h3>Rincian Pembayaran</h3>
            <button type="button" class="payment-modal-close" onclick="closePaymentModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="payment-detail-list">
            <div class="payment-detail-row">
                <span>Nomor Pesanan</span>
                <strong id="modalKode">-</strong>
            </div>
            <div class="payment-detail-row">
                <span>Status Pesanan</span>
                <strong id="modalStatusPesanan">-</strong>
            </div>
            <div class="payment-detail-row">
                <span>Produk</span>
                <strong id="modalProduk">-</strong>
            </div>
            <div class="payment-detail-row">
                <span>Jumlah</span>
                <strong id="modalQty">-</strong>
            </div>
            <div class="payment-detail-row">
                <span>Metode Pembayaran</span>
                <strong id="modalMetode">-</strong>
            </div>
            <div class="payment-detail-row">
                <span>Status Pembayaran</span>
                <strong id="modalStatusBayar">-</strong>
            </div>
            <div class="payment-detail-row">
                <span>Waktu Pesan</span>
                <strong id="modalTanggal">-</strong>
            </div>
            <div class="payment-detail-row total-row">
                <span>Total Pembayaran</span>
                <strong id="modalTotal">-</strong>
            </div>
        </div>

        <button type="button" class="order-btn-wa" onclick="closePaymentModal()">
            Tutup
        </button>
    </div>
</div>

<script>
    const tabs = document.querySelectorAll('.order-tab');
    const searchInput = document.getElementById('orderSearchInput');
    const orderItems = document.querySelectorAll('.order-filter-item');
    const emptyFilterState = document.getElementById('emptyFilterState');
    const activeSection = document.getElementById('activeOrdersSection');
    const pastSection = document.getElementById('riwayat-pesanan');

    let currentFilter = document.querySelector('.order-tab.active')?.dataset.filter || 'semua';

    function applyOrderFilters() {
        const keyword = (searchInput?.value || '').trim().toLowerCase();
        let visibleCount = 0;
        let activeVisible = 0;
        let pastVisible = 0;

        orderItems.forEach(item => {
            const status = item.dataset.status;
            const text = item.dataset.search || '';
            const matchTab = currentFilter === 'semua' || status === currentFilter;
            const matchSearch = keyword === '' || text.includes(keyword);
            const show = matchTab && matchSearch;

            item.style.display = show ? '' : 'none';
            if (show) {
                visibleCount++;
                if (status === 'diproses') activeVisible++;
                else pastVisible++;
            }
        });

        if (activeSection) {
            activeSection.style.display = (currentFilter === 'semua' || currentFilter === 'diproses') && activeVisible > 0 ? '' : 'none';
        }

        if (pastSection && orderItems.length > 0) {
            pastSection.style.display = (currentFilter === 'diproses') ? 'none' : '';
        }

        if (emptyFilterState && orderItems.length > 0) {
            emptyFilterState.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            currentFilter = tab.dataset.filter;
            applyOrderFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyOrderFilters);
    }

    if (orderItems.length > 0) {
        applyOrderFilters();
    }

    function openPaymentModal(btn) {
        document.getElementById('modalKode').textContent = btn.dataset.kode || '-';
        document.getElementById('modalStatusPesanan').textContent = btn.dataset.status || '-';
        document.getElementById('modalProduk').textContent = btn.dataset.produk || '-';
        document.getElementById('modalQty').textContent = btn.dataset.qty || '-';
        document.getElementById('modalMetode').textContent = btn.dataset.metode || '-';
        document.getElementById('modalStatusBayar').textContent = btn.dataset.statusBayar || '-';
        document.getElementById('modalTanggal').textContent = btn.dataset.tanggal || '-';
        document.getElementById('modalTotal').textContent = btn.dataset.total || '-';
        document.getElementById('paymentDetailModal').classList.add('open');
    }

    function closePaymentModal() {
        document.getElementById('paymentDetailModal').classList.remove('open');
    }
</script>

</body>
</html>
