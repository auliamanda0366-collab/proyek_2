<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - TAC Floristry</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Konfigurasi Tailwind CSS -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        blush: '#FFF7F7',
                        pinksoft: '#FCEAEC',
                        pinkmain: '#D77D91',
                        mauve: '#98465D',
                        mauvedark: '#853B52',
                        ink: '#30252A',
                        muted: '#88777C',
                        sage: '#D3E8D0',
                        sageDark: '#526B50'
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif']
                    }
                }
            }
        }
    </script>

    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        html,
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #FFF7F7;
            overflow-x: clip;
        }

        .chart-bar {
            transition: height .3s ease;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen bg-blush text-ink" @yield('body_attrs')>

@include('admin.components.header')

<main class="mx-auto max-w-6xl space-y-4 px-3.5 pb-28 pt-4 sm:space-y-8 sm:px-5 sm:pb-32 sm:pt-6">
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-green-100 bg-sage/60 px-5 py-3.5 text-sm font-medium text-sageDark shadow-sm">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 rounded-2xl border border-red-100 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-700 shadow-sm">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <path stroke-linecap="round" d="M12 8v4m0 4h.01"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @yield('content')
</main>

@include('admin.components.bottom-nav')

<!-- Live Order Auto-Refresh Toast -->
<div id="adminLiveToast"
     class="fixed left-3 right-3 top-20 z-50 hidden items-center gap-3 rounded-2xl border border-pink-200 bg-white px-4 py-3 shadow-xl sm:left-auto sm:right-4 sm:max-w-sm">
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-pinksoft text-mauve">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-4.5-5.8V4a1.5 1.5 0 0 0-3 0v1.2A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 0 1-6 0"/>
        </svg>
    </span>
    <div class="min-w-0 flex-1">
        <p id="adminLiveToastTitle" class="text-xs font-bold text-ink">Pembaruan Pesanan</p>
        <p id="adminLiveToastText" class="mt-0.5 text-[11px] text-muted">Memuat data terbaru...</p>
    </div>
    <a id="adminLiveToastLink"
       href="{{ route('admin.pesanan.index') }}"
       class="hidden shrink-0 rounded-full bg-mauve px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-mauvedark">
        Lihat
    </a>
</div>

@php
    $adminLiveStatusUrl = route('admin.pesanan.live-status');
    $adminShouldAutoReload = request()->routeIs([
        'admin.dashboard',
        'admin.pesanan.index',
        'admin.pesanan.verifikasi',
        'admin.users.index',
    ]);
@endphp

<script>
(function () {
    const liveStatusUrl = @json($adminLiveStatusUrl);
    const shouldAutoReload = @json($adminShouldAutoReload);
    const POLL_INTERVAL_MS = 5000;

    let lastSignature = null;
    let lastLatestOrderId = null;
    let isChecking = false;
    let pendingReload = false;

    function updateNotifBadges(count) {
        const displayCount = count > 99 ? '99+' : String(count);
        document.querySelectorAll('[data-admin-notif-badge]').forEach(el => {
            el.textContent = displayCount;
            if (count > 0) {
                el.classList.remove('hidden');
            } else {
                el.classList.add('hidden');
            }
        });
    }

    function showLiveToast(title, text, showLink) {
        const toast = document.getElementById('adminLiveToast');
        const titleEl = document.getElementById('adminLiveToastTitle');
        const textEl = document.getElementById('adminLiveToastText');
        const linkEl = document.getElementById('adminLiveToastLink');
        if (!toast || !titleEl || !textEl) return;

        titleEl.textContent = title;
        textEl.textContent = text;

        if (linkEl) {
            linkEl.classList.toggle('hidden', !showLink);
        }

        toast.classList.remove('hidden');
        toast.classList.add('flex');
    }

    function isUserTyping() {
        const active = document.activeElement;
        if (!active) return false;
        const tag = active.tagName;
        return tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || active.isContentEditable;
    }

    async function checkLiveOrders() {
        if (isChecking || document.visibilityState !== 'visible') return;
        isChecking = true;

        try {
            const response = await fetch(liveStatusUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                cache: 'no-store'
            });

            if (!response.ok) return;
            const data = await response.json();
            if (!data || !data.signature) return;

            updateNotifBadges(Number(data.notif_count || 0));

            if (lastSignature === null) {
                lastSignature = data.signature;
                lastLatestOrderId = Number(data.latest_order_id || 0);
                return;
            }

            if (data.signature !== lastSignature) {
                const isNewOrder = Number(data.latest_order_id || 0) > lastLatestOrderId;
                const customerName = data.latest_customer || 'Pelanggan';

                lastSignature = data.signature;
                lastLatestOrderId = Number(data.latest_order_id || 0);

                if (shouldAutoReload) {
                    const title = isNewOrder ? 'Pesanan Baru Masuk!' : 'Status Pesanan Diperbarui';
                    if (isUserTyping()) {
                        pendingReload = true;
                        showLiveToast(
                            title,
                            isNewOrder
                                ? 'Dari ' + customerName + '. Halaman akan diperbarui setelah selesai mengetik.'
                                : 'Ada pembaruan data pesanan terbaru.',
                            false
                        );
                    } else {
                        showLiveToast(
                            title,
                            isNewOrder
                                ? 'Pesanan dari ' + customerName + ' masuk. Memperbarui halaman...'
                                : 'Bukti pembayaran / status diperbarui. Memuat ulang...',
                            false
                        );
                        setTimeout(() => window.location.reload(), 800);
                    }
                } else if (isNewOrder) {
                    showLiveToast(
                        'Pesanan Baru Masuk!',
                        'Pesanan baru dari ' + customerName + ' menunggu diproses.',
                        true
                    );
                }
            }
        } catch (err) {
            // Abaikan error jaringan sementara saat polling
        } finally {
            isChecking = false;
        }
    }

    document.addEventListener('focusout', () => {
        if (pendingReload && !isUserTyping()) {
            pendingReload = false;
            setTimeout(() => window.location.reload(), 400);
        }
    });

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') {
            checkLiveOrders();
        }
    });

    checkLiveOrders();
    setInterval(checkLiveOrders, POLL_INTERVAL_MS);
})();
</script>

@stack('scripts')

</body>
</html>
