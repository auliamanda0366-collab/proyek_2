
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | TAC Floristry</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
</head>
<body>

<div class="container">
    @include('components.header')

    <header class="page-header">
        <a href="/pesanan">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1>Checkout</h1>
    </header>

    <main class="checkout-content">

        <section class="checkout-section">
            <h3>Informasi Pemesan</h3>

            <form id="checkoutForm" onsubmit="submitCheckout(event)">

                <label>Nama Lengkap</label>
                <input type="text" placeholder="Masukkan nama lengkap" required>

                <label>Nomor Telepon</label>
                <input type="tel" placeholder="Masukkan nomor telepon" required>

                <!-- <label>Alamat Pengiriman</label>
                <textarea placeholder="Masukkan alamat lengkap" required></textarea> -->

                <label>Catatan Pesanan</label>
                <textarea placeholder="Catatan tambahan (opsional)"></textarea>

                <h3>Metode Pembayaran</h3>

                <label class="payment-option">
                    <input type="radio" name="payment" value="Transfer Bank" required>
                    Transfer Bank
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment" value="COD">
                    Cash on Delivery (COD)
                </label>

                <div class="checkout-section">
                    <h3>Ringkasan Pesanan</h3>
                    <div id="checkoutItems"></div>

                    <div class="total-row">
                        <span>Total Pembayaran</span>
                        <strong id="checkoutTotal">Rp0</strong>
                    </div>
                </div>

                <button type="submit" class="confirm-button">
                    Konfirmasi Pesanan
                </button>

            </form>
        </section>

    </main>

    <nav class="bottom-nav">
        <a href="/">
            <i class="fa-solid fa-house"></i>
            Beranda
        </a>

        <a href="/produk">
            <i class="fa-solid fa-basket-shopping"></i>
            Katalog
        </a>

        <a href="/custom">
            <i class="fa-solid fa-wand-magic-sparkles"></i>
            Custom
        </a>

        <a href="/pesanan" class="active">
            <i class="fa-solid fa-receipt"></i>
            Pesanan
        </a>

        <a href="/profil">
            <i class="fa-regular fa-user"></i>
            Profil
        </a>
    </nav>

</div>

<script src="{{ asset('js/keranjang.js') }}"></script>
</body>
</html>
