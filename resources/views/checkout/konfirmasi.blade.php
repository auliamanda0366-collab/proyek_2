<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Konfirmasi Pembayaran | TAC Floristry</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
</head>
<body>
@php
    $totalBayar = ($pesanan->pembayaran && $pesanan->pembayaran->jumlah_pembayaran)
        ? (float) $pesanan->pembayaran->jumlah_pembayaran
        : (float) ($pesanan->detailPesanan?->sum('subtotal') ?? 0);
    $jumlahProduk = $pesanan->jumlah_pesanan ?? 1;
    $metodeLabel = $pesanan->pembayaran?->metode_pembayaran ?? 'BRI 0028 0111 0281 508 a/n Tia Aulia Cahyani';
    $statusBayar = $pesanan->pembayaran?->status_pembayaran ?? 'Menunggu bukti';
    $defaultSender = old('nama_pengirim', $pelanggan->nama ?? session('nama_pelanggan', ''));
    $defaultBank = old('bank_asal', $selectedMethod['channel'] ?? '');
    $defaultDate = old('tanggal_transfer', date('Y-m-d'));
    $defaultNominal = old('nominal_transfer', $totalBayar > 0 ? (int) $totalBayar : '');
@endphp

<div class="container">
    @include('components.header', ['showCart' => true])

    <main class="confirm-page">

        <!-- BACK & HEADING -->
        <div class="confirm-top-back">
            <a href="{{ !empty($isDraft) ? route('checkout.index') : route('pesanan.index') }}" class="confirm-back-link">
                <i class="fa-solid fa-arrow-left"></i>
                <span>{{ !empty($isDraft) ? 'Kembali ke Checkout' : 'Kembali ke Pesanan' }}</span>
            </a>
        </div>

        <section class="confirm-hero">
            <h1>Konfirmasi pembayaran</h1>
            <p>Sudah melakukan transfer? Lengkapi detail di bawah dan lampirkan bukti pembayaran Anda.</p>
        </section>

        @if($errors->any())
            <div class="checkout-error-box">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>
                    <strong>Mohon lengkapi data berikut:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- KARTU RINGKASAN TOTAL PEMBAYARAN -->
        <section class="confirm-card confirm-summary-card">
            <div class="summary-top-row">
                <span class="summary-label">Total pembayaran</span>
                <span class="summary-count">{{ $jumlahProduk }} Produk</span>
            </div>

            <div class="summary-amount">
                Rp {{ number_format($totalBayar, 0, ',', '.') }}
            </div>

            <div class="summary-bottom-row">
                <span class="summary-method">
                    <i class="fa-solid {{ $selectedMethod['icon'] ?? 'fa-building-columns' }}"></i>
                    <span>{{ $selectedMethod['channel'] ?? 'Transfer Bank' }}</span>
                </span>

                <span class="summary-status-pill">{{ $statusBayar }}</span>
            </div>

            <div class="summary-target-box">
                <div>
                    <small>Rekening / Tujuan Transfer</small>
                    <strong>{{ $metodeLabel }}</strong>
                </div>
                @if(!empty($selectedMethod['copy_number']))
                    <button type="button"
                            class="copy-btn"
                            onclick="copyTarget('{{ $selectedMethod['copy_number'] }}', this)">
                        Salin
                    </button>
                @endif
            </div>
        </section>

        <form action="{{ route('checkout.konfirmasi.store', $pesanan->id_pesanan) }}"
              method="POST"
              enctype="multipart/form-data"
              id="confirmPaymentForm">
            @csrf

            <!-- KARTU DETAIL TRANSFER -->
            <section class="confirm-card">
                <div class="card-title-row">
                    <h2>Detail transfer</h2>
                    <span class="required-note">* Wajib diisi</span>
                </div>

                <div class="confirm-field">
                    <label for="nama_pengirim">NAMA PENGIRIM <span>*</span></label>
                    <input type="text"
                           id="nama_pengirim"
                           name="nama_pengirim"
                           value="{{ $defaultSender }}"
                           placeholder="Nama sesuai rekening pengirim"
                           required>
                </div>

                <div class="confirm-field">
                    <label for="bank_asal">BANK ASAL <span>*</span></label>
                    <input type="text"
                           id="bank_asal"
                           name="bank_asal"
                           value="{{ $defaultBank }}"
                           placeholder="Masukkan nama bank pengirim (BRI, ShopeePay, Dana, dll)"
                           required>
                </div>

                <div class="confirm-field">
                    <label for="tanggal_transfer">TANGGAL TRANSFER <span>*</span></label>
                    <input type="date"
                           id="tanggal_transfer"
                           name="tanggal_transfer"
                           value="{{ $defaultDate }}"
                           required>
                </div>

                <div class="confirm-field">
                    <label for="nominal_transfer">NOMINAL TRANSFER <span>*</span></label>
                    <div class="nominal-input-wrap">
                        <span class="nominal-prefix">Rp</span>
                        <input type="number"
                               id="nominal_transfer"
                               name="nominal_transfer"
                               value="{{ $defaultNominal }}"
                               min="0"
                               placeholder="Masukkan nominal transfer"
                               required>
                    </div>
                    <p class="field-hint">Isi sesuai nominal yang tertera pada bukti transfer.</p>
                </div>
            </section>

            <!-- KARTU BUKTI PEMBAYARAN -->
            <section class="confirm-card">
                <h2 class="card-single-title">Bukti pembayaran <span class="req-star">*</span></h2>
                <p class="proof-subtitle">
                    Pastikan nominal, tanggal, dan nama pengirim terlihat jelas pada bukti transfer.
                </p>

                <input type="file"
                       id="bukti_pembayaran"
                       name="bukti_pembayaran"
                       accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                       class="hidden-file-input"
                       onchange="handleProofFile(this)"
                       required>

                <label for="bukti_pembayaran" class="proof-upload-zone" id="proofUploadZone">
                    <div id="proofDefaultState" class="proof-default-state">
                        <div class="upload-icon-circle">
                            <i class="fa-solid fa-arrow-up-from-bracket"></i>
                        </div>
                        <strong class="upload-title">Pilih bukti pembayaran</strong>
                        <span class="upload-meta">JPG, PNG, atau PDF • maks. 10 MB</span>
                    </div>

                    <div id="proofPreviewState" class="proof-preview-state" style="display:none;">
                        <img id="proofPreviewImg" src="" alt="Preview Bukti Transfer" style="display:none;">
                        <div id="proofFileName" class="proof-file-name"></div>
                        <span class="change-proof-pill">Ganti file</span>
                    </div>
                </label>

                <div class="proof-info-note">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>Gunakan foto yang jelas dan tidak miring agar proses verifikasi lebih cepat.</span>
                </div>
            </section>

            <!-- TOMBOL KIRIM -->
            <div class="confirm-submit-wrap">
                <button type="submit" class="confirm-submit-btn">
                    <span>Kirim Bukti Pembayaran</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
                <p class="confirm-verify-note">Bukti pembayaran akan diverifikasi dalam 1x24 jam.</p>
            </div>
        </form>

    </main>

    @include('components.bottom-nav')
</div>

<script>
    @if(session('clear_cart'))
        localStorage.removeItem('tac_floristry_cart');
        window.dispatchEvent(new Event('cartUpdated'));
    @endif

    function copyTarget(number, btn) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(number).then(() => {
                const orig = btn.textContent;
                btn.textContent = 'Disalin!';
                setTimeout(() => { btn.textContent = orig; }, 1400);
            });
        }
    }

    function handleProofFile(input) {
        const file = input.files && input.files[0];
        const defaultState = document.getElementById('proofDefaultState');
        const previewState = document.getElementById('proofPreviewState');
        const previewImg = document.getElementById('proofPreviewImg');
        const fileName = document.getElementById('proofFileName');

        if (!file) {
            defaultState.style.display = 'flex';
            previewState.style.display = 'none';
            return;
        }

        defaultState.style.display = 'none';
        previewState.style.display = 'flex';
        fileName.textContent = file.name;

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                previewImg.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            previewImg.style.display = 'none';
        }
    }
</script>
</body>
</html>
