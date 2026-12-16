
@php
    $store = $storeProfile ?? \App\Support\StoreProfileConfig::load();
    $storeName = $store['store_name'] ?? 'TAC Floristry';
    $storeDesc = $store['store_description'] ?? 'Beautiful flowers, beautiful moments';
@endphp

<header class="main-header">

    <!-- LOGO DAN BRAND -->
    <a href="{{ route('beranda') }}" class="header-brand">

        <div class="header-logo">
            <img
                src="{{ asset('images/logo.jpg') }}"
                alt="TAC Floristry"
                class="header-logo-image"
            >
        </div>

        <div class="header-brand-text">
            <h2>{{ $storeName }}</h2>
            <p>{{ $storeDesc }}</p>
        </div>

    </a>

    <!-- BAGIAN KANAN HEADER -->
    <div class="header-actions">

        <!-- IKON KERANJANG -->
        @if(($showCart ?? false) && session()->has('id_pelanggan'))

            <a href="{{ route('keranjang.index') }}" class="header-cart" title="Keranjang Belanja">
                <i class="fa-solid fa-bag-shopping"></i>
                <span class="cart-count" id="headerCartCount">0</span>
            </a>

        @endif

        <!-- INFORMASI PELANGGAN -->
        @if(session()->has('id_pelanggan'))

            <div class="header-user">

                <div class="header-user-icon">
                    <i class="fa-regular fa-user"></i>
                </div>

                <div class="header-user-info">
                    <span>Selamat datang,</span>
                    <strong>{{ session('nama_pelanggan') }}</strong>
                </div>

                <form action="{{ route('pelanggan.logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="header-logout" title="Logout">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>

            </div>

        @else

            <a href="{{ route('pelanggan.login') }}" class="header-login">
                <i class="fa-regular fa-user"></i>
                Login
            </a>

        @endif

    </div>

</header>

<style>
    .header-logo {
        width: 150px;
        height: 75px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: transparent;
        flex-shrink: 0;
    }

    .header-logo-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .header-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
    }
</style>

@if(($showCart ?? false) && session()->has('id_pelanggan'))
<script>
document.addEventListener('DOMContentLoaded', function () {

    function updateHeaderCart() {
        let cart = [];

        try {
            cart = JSON.parse(
                localStorage.getItem('tac_floristry_cart')
            ) || [];
        } catch (error) {
            cart = [];
        }

        const total = cart.reduce((sum, item) => {
            return sum + (Number(item.qty) || 0);
        }, 0);

        const badge = document.getElementById('headerCartCount');

        if (badge) {
            badge.textContent = total;
            badge.style.display = total > 0 ? 'inline-flex' : 'none';
        }
    }

    updateHeaderCart();

    window.addEventListener('cartUpdated', updateHeaderCart);
    window.addEventListener('storage', updateHeaderCart);
    window.addEventListener('pageshow', updateHeaderCart);

});
</script>
@endif
