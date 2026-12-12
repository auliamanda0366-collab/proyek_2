<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Keranjang Belanja | TAC Floristry</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pesanan.css') }}">
</head>

<body>

<div class="container">

    <!-- HEADER GLOBAL -->
    @include('components.header', ['showCart' => true])

    <!-- JUDUL HALAMAN -->
    <section class="cart-heading">
        <h1>Keranjang Belanja</h1>
        <p>Periksa kembali buket pilihanmu 🌸</p>
    </section>

    <!-- ISI KERANJANG -->
    <main class="pesanan-content">

        <div id="cartItems"></div>

        <div class="cart-summary">
            <div class="summary-row">
                <span>Total Belanja</span>
                <strong id="cartTotal">Rp0</strong>
            </div>

            <a href="{{ route('checkout.index') }}"
               id="checkoutButton"
               class="checkout-button">

                Lanjut ke Checkout
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

    </main>

    <!-- BOTTOM NAVIGATION -->
    @include('components.bottom-nav')

</div>

<script src="{{ asset('js/keranjang.js') }}"></script>

</body>
</html>
