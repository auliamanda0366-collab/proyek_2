<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | TAC Floristry</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
</head>
<body>
@php
    $namaValue = old('nama', $pelanggan->nama ?? session('nama_pelanggan', ''));
    $hpValue = old('no_hp', $pelanggan->no_hp ?? session('no_hp_pelanggan', ''));
    $alamatValue = old('alamat', $pelanggan->alamat ?? session('alamat_pelanggan', ''));
    $methods = $paymentMethods ?? \App\Http\Controllers\CheckoutController::paymentMethods();
    $selectedPayment = old('metode_pembayaran', $methods[0]['label'] ?? '');
@endphp

<div class="container">
    @include('components.header', ['showCart' => true])

    <header class="page-header">
        <a href="{{ route('keranjang.index') }}" aria-label="Kembali ke Keranjang">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1>Checkout</h1>
    </header>

    <main class="checkout-content">

        @if($errors->any())
            <div class="checkout-error-box">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>
                    <strong>Periksa kembali data checkout:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form id="checkoutForm" action="{{ route('checkout.store') }}" method="POST" onsubmit="prepareCheckoutSubmit(event)">
            @csrf
            <input type="hidden" name="cart_items" id="cartItemsInput" value="">

            <!-- INFORMASI PEMESAN (AUTO-FILL DARI AKUN) -->
            <section class="checkout-section">
                <div class="section-head-row">
                    <h3>Informasi Pemesan</h3>
                    <span class="account-pill"><i class="fa-solid fa-user-check"></i> Dari Akun</span>
                </div>

                <label for="nama">Nama Lengkap</label>
                <input type="text"
                       id="nama"
                       name="nama"
                       value="{{ $namaValue }}"
                       placeholder="Masukkan nama lengkap"
                       required>

                <label for="no_hp">Nomor Telepon / WhatsApp</label>
                <input type="tel"
                       id="no_hp"
                       name="no_hp"
                       value="{{ $hpValue }}"
                       placeholder="Masukkan nomor telepon"
                       required>

                <label for="alamat">Alamat</label>
                <input type="text"
                       id="alamat"
                       name="alamat"
                       value="{{ $alamatValue }}"
                       placeholder="Alamat pengiriman / pengambilan">

                <label for="catatan_custom">Catatan Pesanan / Kartu Ucapan</label>
                <textarea id="catatan_custom"
                          name="catatan_custom"
                          placeholder="Tuliskan pesan kartu ucapan atau catatan tambahan (opsional)">{{ old('catatan_custom') }}</textarea>
            </section>

            <!-- METODE PEMBAYARAN (BRI, SHOPEEPAY, DANA) -->
            <section class="checkout-section">
                <h3>Metode Pembayaran</h3>
                <p class="payment-subtitle">Pilih rekening atau e-wallet tujuan transfer berikut:</p>

                <div class="payment-list">
                    @foreach($methods as $method)
                        <label class="payment-card {{ $selectedPayment === $method['label'] ? 'is-selected' : '' }}">
                            <input type="radio"
                                   name="metode_pembayaran"
                                   value="{{ $method['label'] }}"
                                   {{ $selectedPayment === $method['label'] ? 'checked' : '' }}
                                   required>
                            <div class="payment-card-icon">
                                <i class="fa-solid {{ $method['icon'] }}"></i>
                            </div>
                            <div class="payment-card-info">
                                <span class="payment-channel">{{ $method['channel'] }}</span>
                                <strong class="payment-number">{{ $method['number'] }}</strong>
                                <span class="payment-holder">a/n {{ $method['holder'] }}</span>
                            </div>
                            <button type="button"
                                    class="copy-btn"
                                    onclick="copyAccountNumber(event, '{{ $method['copy_number'] }}', this)">
                                Salin
                            </button>
                        </label>
                    @endforeach
                </div>
            </section>

            <!-- RINGKASAN PESANAN -->
            <section class="checkout-section">
                <h3>Ringkasan Pesanan</h3>
                <div id="checkoutItems"></div>

                <div class="total-row">
                    <span>Total Pembayaran</span>
                    <strong id="checkoutTotal">Rp0</strong>
                </div>
            </section>

            <button type="submit" class="confirm-button">
                Lanjut ke Konfirmasi Pembayaran
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>

    </main>

    @include('components.bottom-nav')
</div>

<script src="{{ asset('js/keranjang.js') }}"></script>
<script>
    document.querySelectorAll('.payment-card input[type="radio"]').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.payment-card').forEach(card => card.classList.remove('is-selected'));
            radio.closest('.payment-card')?.classList.add('is-selected');
        });
    });

    function copyAccountNumber(event, number, btn) {
        event.preventDefault();
        event.stopPropagation();

        if (navigator.clipboard) {
            navigator.clipboard.writeText(number).then(() => {
                const orig = btn.textContent;
                btn.textContent = 'Disalin!';
                setTimeout(() => { btn.textContent = orig; }, 1400);
            });
        }
    }

    function prepareCheckoutSubmit(event) {
        const cart = typeof getCart === 'function' ? getCart() : [];

        if (!cart || cart.length === 0) {
            event.preventDefault();
            alert('Keranjang masih kosong.');
            window.location.href = '{{ route('keranjang.index') }}';
            return;
        }

        document.getElementById('cartItemsInput').value = JSON.stringify(cart);
    }
</script>
</body>
</html>
