@php
    $notifCount = $adminOrderNotifCount ?? 0;
    $orderNotifs = $adminOrderNotifs ?? collect();
    $store = $storeProfile ?? \App\Support\StoreProfileConfig::load();
    $adminUser = auth('admin')->user();
    $adminName = $adminUser?->name ?? 'Admin TAC Floristry';
    $adminEmail = $adminUser?->email ?? '';
    $storeName = $store['store_name'] ?? 'TAC Floristry';
    $storeTagline = $store['store_tagline'] ?? 'BOUQUET & GIFT';
    $storeLogo = !empty($store['store_logo']) ? asset($store['store_logo']) : null;
    $rawAdminAvatar = $adminUser?->foto_profil;
    $adminAvatar = !empty($rawAdminAvatar)
        ? (str_starts_with($rawAdminAvatar, 'http') ? $rawAdminAvatar : asset($rawAdminAvatar))
        : null;
@endphp

<header class="sticky top-0 z-40 border-b border-pink-100/80 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-3">

        <!-- Logo & Nama Usaha -->
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <div class="admin-header-logo flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-pink-100 bg-pink-50 text-center">
                @if($storeLogo)
                    <img src="{{ $storeLogo }}" alt="{{ $storeName }}" class="h-full w-full object-cover">
                @else
                    <div>
                        <p class="font-serif text-lg font-bold leading-4 text-ink">TAC</p>
                        <p class="font-serif text-[9px] italic text-ink">Floristry</p>
                        <p class="mt-1 text-[5px] tracking-widest text-mauve">{{ $storeTagline }}</p>
                    </div>
                @endif
            </div>
            <div class="hidden sm:block">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-mauve">Admin Panel</p>
                <p class="font-serif text-base font-bold text-ink">{{ $storeName }}</p>
            </div>
        </a>

        <!-- Notifikasi Pesanan & Menu Profil Admin -->
        <div class="flex items-center gap-3">
            <!-- Dropdown Notifikasi Pesanan -->
            <div class="relative" x-data="{ notifOpen: false }" @click.outside="notifOpen = false">
                <button type="button"
                        @click="notifOpen = !notifOpen"
                        class="relative flex h-10 w-10 items-center justify-center rounded-full text-ink transition hover:bg-pink-50 hover:text-mauve"
                        aria-label="Notifikasi Pesanan">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-4.5-5.8V4a1.5 1.5 0 0 0-3 0v1.2A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 0 1-6 0"/>
                    </svg>
                    <span data-admin-notif-badge
                          class="absolute right-0.5 top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-mauve px-1 text-[10px] font-bold text-white {{ $notifCount > 0 ? '' : 'hidden' }}">
                        {{ $notifCount > 99 ? '99+' : $notifCount }}
                    </span>
                </button>

                <!-- Panel Notifikasi -->
                <div x-cloak x-show="notifOpen" x-transition
                     class="absolute right-0 top-full z-50 mt-2 w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl border border-pink-100 bg-white shadow-xl">
                    <div class="flex items-center justify-between border-b border-pink-50 bg-blush px-4 py-3">
                        <p class="text-xs font-bold text-ink">Notifikasi Pesanan</p>
                        @if($notifCount > 0)
                            <span class="rounded-full bg-mauve px-2.5 py-0.5 text-[10px] font-bold text-white">
                                {{ $notifCount }} Aktif
                            </span>
                        @endif
                    </div>

                    <div class="max-h-72 divide-y divide-pink-50 overflow-y-auto">
                        @forelse($orderNotifs as $order)
                            @php
                                $pelangganNama = $order->pelanggan?->nama ?? 'Pelanggan';
                                $produkList = ($order->detailPesanan ?? collect())
                                    ->map(fn ($d) => $d->produk?->nama_produk)
                                    ->filter()
                                    ->implode(', ');
                                $ringkasan = $produkList !== '' ? $produkList : ($order->catatan_custom ?: 'Pesanan Buket');
                                $nominal = ($order->pembayaran && $order->pembayaran->jumlah_pembayaran)
                                    ? (float) $order->pembayaran->jumlah_pembayaran
                                    : (float) ($order->detailPesanan?->sum('subtotal') ?? 0);
                            @endphp
                            <a href="{{ route('admin.pesanan.index') }}"
                               class="block px-4 py-3 transition hover:bg-blush/70">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="truncate text-xs font-bold text-ink">
                                        Pesanan baru dari {{ $pelangganNama }}
                                    </p>
                                    <span class="shrink-0 rounded-full bg-pinksoft px-2 py-0.5 text-[10px] font-semibold text-mauve">
                                        {{ $order->status_pesanan ?? 'Menunggu' }}
                                    </span>
                                </div>
                                <p class="mt-1 truncate text-xs text-muted">{{ $ringkasan }}</p>
                                <div class="mt-1.5 flex items-center justify-between text-[11px]">
                                    <span class="font-semibold text-mauve">
                                        Rp {{ number_format($nominal, 0, ',', '.') }}
                                    </span>
                                    <span class="text-muted">
                                        {{ $order->created_at?->diffForHumans() ?? 'Baru saja' }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="px-4 py-8 text-center">
                                <p class="text-xs font-semibold text-ink">Belum ada pesanan baru</p>
                                <p class="mt-1 text-[11px] text-muted">Notifikasi akan muncul otomatis saat ada pesanan masuk.</p>
                            </div>
                        @endforelse
                    </div>

                    <a href="{{ route('admin.pesanan.index') }}"
                       class="block border-t border-pink-50 bg-pinksoft/50 py-2.5 text-center text-xs font-semibold text-mauve transition hover:bg-pinksoft">
                        Lihat Semua Pesanan →
                    </a>
                </div>
            </div>

            <!-- Dropdown Profil Admin (Foto Profil, Usaha, Setting Sandi, Logout) -->
            <div class="relative" x-data="{ profileOpen: false }" @click.outside="profileOpen = false">
                <button type="button"
                        @click="profileOpen = !profileOpen"
                        aria-label="Profil & Pengaturan Admin"
                        title="{{ $adminName }}"
                        class="admin-header-avatar flex h-11 w-11 items-center justify-center overflow-hidden rounded-full border-2 border-pink-100 bg-pink-100 text-mauve transition hover:border-mauve">
                    @if($adminAvatar)
                        <img src="{{ $adminAvatar }}" alt="{{ $adminName }}" class="h-full w-full object-cover">
                    @else
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M20 21a8 8 0 0 0-16 0m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/>
                        </svg>
                    @endif
                </button>

                <!-- Menu Dropdown Profil -->
                <div x-cloak x-show="profileOpen" x-transition
                     class="absolute right-0 top-full z-50 mt-2 w-64 overflow-hidden rounded-2xl border border-pink-100 bg-white shadow-xl">
                    <!-- Ringkasan Akun -->
                    <div class="flex items-center gap-3 border-b border-pink-50 bg-blush px-4 py-3.5">
                        <div class="admin-header-avatar flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-full bg-pink-100 text-mauve">
                            @if($adminAvatar)
                                <img src="{{ $adminAvatar }}" alt="{{ $adminName }}" class="h-full w-full object-cover">
                            @else
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/>
                                </svg>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-bold text-ink">{{ $adminName }}</p>
                            @if($adminEmail)
                                <p class="truncate text-[11px] text-muted">{{ $adminEmail }}</p>
                            @else
                                <p class="truncate text-[11px] text-muted">{{ $storeName }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Daftar Menu -->
                    <div class="p-2 space-y-1">
                        <a href="{{ route('admin.profil.index') }}"
                           class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-semibold text-ink transition hover:bg-pinksoft/70 hover:text-mauve">
                            <svg class="h-4 w-4 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/>
                            </svg>
                            <span>Profil Admin &amp; Identitas Usaha</span>
                        </a>

                        <a href="{{ route('admin.profil.index') }}#keamanan"
                           class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-semibold text-ink transition hover:bg-pinksoft/70 hover:text-mauve">
                            <svg class="h-4 w-4 text-mauve" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <circle cx="12" cy="12" r="3"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h.08a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v.08a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                            </svg>
                            <span>Pengaturan &amp; Kata Sandi</span>
                        </a>
                    </div>

                    <!-- Logout -->
                    <div class="border-t border-pink-50 p-2">
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4m7 14 5-5-5-5m5 5H9"/>
                                </svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</header>
