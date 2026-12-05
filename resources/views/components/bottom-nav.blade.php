
<nav class="bottom-nav">

    <a href="{{ route('beranda') }}"
       class="nav-item {{ request()->routeIs('beranda') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i>
        <span>Beranda</span>
    </a>

    <a href="{{ route('produk.index') }}"
       class="nav-item {{ request()->routeIs('produk.*') ? 'active' : '' }}">
        <i class="fa-solid fa-spa"></i>
        <span>Katalog</span>
    </a>

    <a href="{{ route('custom.index') }}"
       class="nav-item {{ request()->routeIs('custom.*') ? 'active' : '' }}">
        <i class="fa-solid fa-wand-magic-sparkles"></i>
        <span>Custom</span>
    </a>

    <a href="{{ route('pesanan.index') }}"
       class="nav-item {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">
        <i class="fa-solid fa-receipt"></i>
        <span>Pesanan</span>

        @if(session()->has('id_pelanggan'))
            <span class="cart-count" id="navCartCount">0</span>
        @endif
    </a>

    <a href="{{ route('profil.index') }}"
       class="nav-item {{ request()->routeIs('profil.*') ? 'active' : '' }}">
        <i class="fa-regular fa-user"></i>
        <span>Profil</span>
    </a>

</nav>

@if(session()->has('id_pelanggan'))
<script>
document.addEventListener('DOMContentLoaded', function () {

    function updateCartCount() {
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

        document.querySelectorAll('.cart-count').forEach(badge => {
            badge.textContent = total;
            badge.style.display = total > 0 ? 'inline-flex' : 'none';
        });
    }

    updateCartCount();

    window.addEventListener('cartUpdated', updateCartCount);
    window.addEventListener('storage', updateCartCount);
    window.addEventListener('pageshow', updateCartCount);

});
</script>
@endif
