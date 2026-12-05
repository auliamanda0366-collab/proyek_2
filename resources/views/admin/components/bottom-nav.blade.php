<nav class="fixed bottom-0 left-0 right-0 z-40 border-t border-pink-100 bg-white/95 backdrop-blur">
    <div class="mx-auto grid max-w-6xl grid-cols-5 px-2 py-3">
        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}"
           class="flex flex-col items-center gap-1 {{ request()->routeIs('admin.dashboard') ? 'text-mauve font-semibold' : 'text-muted' }}">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path d="M3 10h18l-2-6H5zM5 10v10h14V10M9 20v-6h6v6"/>
            </svg>
            <span class="text-xs">Beranda</span>
        </a>

        <!-- Produk -->
        <a href="{{ route('admin.produk.index') }}"
           class="flex flex-col items-center gap-1 {{ request()->routeIs('admin.produk.*') ? 'text-mauve font-semibold' : 'text-muted' }}">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <path d="M12 21v-8m0 0C5 13 4 8 4 5c5 0 8 2 8 8zm0 0c0-6 4-9 8-9 0 5-2 9-8 9zM7 21h10"/>
            </svg>
            <span class="text-xs">Produk</span>
        </a>

        <!-- Kategori -->
        <a href="{{ route('admin.kategori.index') }}"
           class="flex flex-col items-center gap-1 {{ request()->routeIs('admin.kategori.*') ? 'text-mauve font-semibold' : 'text-muted' }}">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            <span class="text-xs">Kategori</span>
        </a>

        <!-- Pelanggan -->
        <a href="{{ route('admin.users.index') }}"
           class="flex flex-col items-center gap-1 {{ request()->routeIs('admin.users.*') ? 'text-mauve font-semibold' : 'text-muted' }}">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                <circle cx="9" cy="8" r="3"/>
                <path d="M3 20v-2a6 6 0 0 1 12 0v2z"/>
                <path d="M16 5a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 5v1h-4"/>
            </svg>
            <span class="text-xs">Pelanggan</span>
        </a>

        <!-- Pesanan -->
        <a href="{{ route('admin.pesanan.index') }}"
           class="relative flex flex-col items-center gap-1 {{ request()->routeIs('admin.pesanan.*') ? 'text-mauve font-semibold' : 'text-muted' }}">
            <div class="relative">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path d="M5 8h14l1 13H4zM9 8V5a3 3 0 0 1 6 0v3"/>
                </svg>
            </div>
            <span class="text-xs">Pesanan</span>
        </a>
    </div>
</nav>
