<nav class="bottom-nav">

    <a href="{{ route('beranda') }}"
       class="nav-item {{ request()->routeIs('beranda') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i>
        <span>Beranda</span>
    </a>

    <a href="{{ route('produk.index') }}"
       class="nav-item {{ request()->routeIs('produk.*', 'custom.*') ? 'active' : '' }}">
        <i class="fa-solid fa-spa"></i>
        <span>Katalog</span>
    </a>

    <a href="{{ route('pesanan.index') }}"
       class="nav-item {{ request()->routeIs('pesanan.*', 'riwayat-pesanan.*') ? 'active' : '' }}">
        <i class="fa-solid fa-receipt"></i>
        <span>Pesanan</span>

        @php
            $showOrderBadge = session()->has('id_pelanggan') && ($userActiveOrderCount ?? 0) > 0;
        @endphp
        <span class="order-badge"
              data-user-order-badge
              style="{{ $showOrderBadge ? '' : 'display:none;' }}">{{ ($userActiveOrderCount ?? 0) > 99 ? '99+' : ($userActiveOrderCount ?? 0) }}</span>
    </a>

    <a href="{{ route('profil.index') }}"
       class="nav-item {{ request()->routeIs('profil.*') ? 'active' : '' }}">
        <i class="fa-regular fa-user"></i>
        <span>Profil</span>
    </a>

</nav>

<!-- Live Sync Toast (Admin -> User) -->
<div id="userLiveToast"
     style="position:fixed;right:12px;left:auto;top:76px;z-index:2000;display:none;align-items:center;gap:12px;width:min(340px, calc(100vw - 24px));padding:12px 15px;border-radius:18px;background:#fffafa;border:1px solid #f0cfd8;box-shadow:0 12px 28px rgba(147,78,97,0.18);font-family:'DM Sans',sans-serif;">
    <span style="width:34px;height:34px;border-radius:50%;background:#fbe8ed;color:#a34e65;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;font-size:14px;">
        <i class="fa-solid fa-bell"></i>
    </span>
    <div style="min-width:0;flex:1;">
        <strong id="userLiveToastTitle" style="display:block;font-size:12px;color:#30252a;line-height:1.3;">Pembaruan Toko</strong>
        <span id="userLiveToastText" style="display:block;font-size:11px;color:#7a686e;margin-top:2px;line-height:1.35;">Memuat perubahan terbaru...</span>
    </div>
    <a id="userLiveToastAction"
       href="{{ route('pesanan.index') }}"
       style="display:none;flex-shrink:0;padding:7px 12px;border-radius:999px;background:#a34e65;color:#fff;font-size:11px;font-weight:700;text-decoration:none;">
        Lihat
    </a>
</div>

@php
    $userLiveStatusUrl = route('user.live-status');
    $userPesananUrl = route('pesanan.index');
    $userLiveScope = 'passive';
    if (request()->routeIs('pesanan.*', 'riwayat-pesanan.*')) {
        $userLiveScope = 'orders';
    } elseif (request()->routeIs('beranda', 'produk.*')) {
        $userLiveScope = 'catalog';
    } elseif (request()->routeIs('custom.*')) {
        $userLiveScope = 'custom';
    }
    $userIsLoggedIn = session()->has('id_pelanggan');
@endphp

@if($userIsLoggedIn)
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if(session('clear_cart'))
        try {
            localStorage.removeItem('tac_floristry_cart');
        } catch (e) {}
    @endif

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

<script>
(function () {
    const liveUrl = @json($userLiveStatusUrl);
    const pesananUrl = @json($userPesananUrl);
    const liveScope = @json($userLiveScope);
    const isLoggedIn = @json($userIsLoggedIn);
    const POLL_INTERVAL_MS = 5000;

    let lastCatalogSig = null;
    let lastCustomSig = null;
    let lastOrdersSig = null;
    let isChecking = false;
    let pendingReload = false;

    function updateOrderBadges(count) {
        if (!isLoggedIn) return;
        const display = count > 99 ? '99+' : String(count);
        document.querySelectorAll('[data-user-order-badge]').forEach(el => {
            el.textContent = display;
            el.style.display = count > 0 ? 'inline-flex' : 'none';
        });
    }

    function showUserLiveToast(title, text, actionHref, actionLabel) {
        const toast = document.getElementById('userLiveToast');
        const titleEl = document.getElementById('userLiveToastTitle');
        const textEl = document.getElementById('userLiveToastText');
        const actionEl = document.getElementById('userLiveToastAction');
        if (!toast || !titleEl || !textEl) return;

        titleEl.textContent = title;
        textEl.textContent = text;

        if (actionEl) {
            if (actionHref) {
                actionEl.href = actionHref;
                actionEl.textContent = actionLabel || 'Lihat';
                actionEl.style.display = 'inline-flex';
            } else {
                actionEl.style.display = 'none';
            }
        }

        toast.style.display = 'flex';
    }

    function isUserBusy() {
        const active = document.activeElement;
        if (active) {
            const tag = active.tagName;
            if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || active.isContentEditable) {
                return true;
            }
        }
        const productModal = document.getElementById('productModal');
        if (productModal && productModal.classList.contains('show')) {
            return true;
        }
        return false;
    }

    function scheduleReload(title, text) {
        if (isUserBusy()) {
            pendingReload = true;
            showUserLiveToast(title, text + ' Akan diperbarui otomatis setelah selesai.', null);
            return;
        }
        showUserLiveToast(title, text, null);
        setTimeout(() => window.location.reload(), 800);
    }

    async function checkAdminUpdates() {
        if (isChecking || document.visibilityState !== 'visible') return;
        isChecking = true;

        try {
            const res = await fetch(liveUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                cache: 'no-store'
            });

            if (!res.ok) return;
            const data = await res.json();
            if (!data) return;

            if (isLoggedIn && typeof data.active_order_count === 'number') {
                updateOrderBadges(data.active_order_count);
            }

            if (lastCatalogSig === null) {
                lastCatalogSig = data.catalog_sig;
                lastCustomSig = data.custom_sig;
                lastOrdersSig = data.orders_sig;
                return;
            }

            const catalogChanged = data.catalog_sig && data.catalog_sig !== lastCatalogSig;
            const customChanged = data.custom_sig && data.custom_sig !== lastCustomSig;
            const ordersChanged = isLoggedIn && data.orders_sig && data.orders_sig !== lastOrdersSig;

            lastCatalogSig = data.catalog_sig;
            lastCustomSig = data.custom_sig;
            lastOrdersSig = data.orders_sig;

            if (liveScope === 'orders' && ordersChanged) {
                const statusInfo = data.latest_order_status
                    ? 'Status terbaru: ' + data.latest_order_status + '. Memuat ulang...'
                    : 'Status pesanan diperbarui admin. Memuat ulang...';
                scheduleReload('Status Pesanan Diperbarui!', statusInfo);
                return;
            }

            if (liveScope === 'catalog' && catalogChanged) {
                scheduleReload('Katalog Diperbarui!', 'Ada perubahan produk atau harga terbaru dari toko.');
                return;
            }

            if (liveScope === 'custom' && customChanged) {
                showUserLiveToast(
                    'Pilihan Custom Diperbarui',
                    'Admin baru saja memperbarui opsi custom buket.',
                    window.location.href,
                    'Muat Ulang'
                );
                return;
            }

            if (ordersChanged && liveScope !== 'orders') {
                const statusText = data.latest_order_status
                    ? 'Status pesananmu sekarang: ' + data.latest_order_status
                    : 'Admin baru saja memperbarui status pesananmu.';
                showUserLiveToast('Update Pesanan!', statusText, pesananUrl, 'Lihat');
            }
        } catch (err) {
            // Abaikan error jaringan sementara
        } finally {
            isChecking = false;
        }
    }

    document.addEventListener('focusout', () => {
        if (pendingReload && !isUserBusy()) {
            pendingReload = false;
            setTimeout(() => window.location.reload(), 400);
        }
    });

    document.addEventListener('click', () => {
        if (pendingReload && !isUserBusy()) {
            pendingReload = false;
            setTimeout(() => window.location.reload(), 400);
        }
    });

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') {
            checkAdminUpdates();
        }
    });

    checkAdminUpdates();
    setInterval(checkAdminUpdates, POLL_INTERVAL_MS);
})();
</script>
