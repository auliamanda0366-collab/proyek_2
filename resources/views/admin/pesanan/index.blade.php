<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Admin TAC Floristry</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        blush: '#FFF7F7',
                        pinkmain: '#D77D91',
                        mauve: '#98465D',
                        ink: '#30252A',
                        muted: '#88777C',
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif']
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-blush text-ink">
<header class="sticky top-0 z-40 border-b border-pink-100 bg-white/90 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-3">
        <div>
            <p class="text-xs font-bold tracking-widest text-mauve">ADMIN TAC FLORISTRY</p>
            <h1 class="font-serif text-xl font-bold">Daftar Pesanan</h1>
        </div>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="rounded-full bg-pink-50 px-4 py-2 text-xs font-semibold text-mauve hover:bg-pink-100">
                Logout
            </button>
        </form>
    </div>
</header>

<main class="mx-auto max-w-6xl space-y-4 px-5 pb-28 pt-6">
    @forelse($pesanans as $pesanan)
        <div class="rounded-2xl border border-pink-100 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-pink-50 pb-3">
                <div>
                    <span class="text-sm font-bold text-mauve">{{ $pesanan['kode'] }}</span>
                    @if(!empty($pesanan['tanggal']))
                        <p class="text-xs text-muted">{{ $pesanan['tanggal'] }}</p>
                    @endif
                </div>
                <span class="rounded-full bg-pink-50 px-3 py-1 text-xs font-semibold text-mauve">
                    {{ $pesanan['status'] }}
                </span>
            </div>

            <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-ink">{{ $pesanan['produk'] }}</h2>
                    <p class="text-sm text-muted">{{ $pesanan['deskripsi'] }}</p>
                    <p class="mt-2 text-xs text-ink">
                        Pemesan: <strong>{{ $pesanan['pelanggan'] }}</strong> ({{ $pesanan['telepon'] }})
                    </p>
                    @if(!empty($pesanan['kartu']))
                        <p class="mt-1 text-xs text-muted">
                            {{ $pesanan['jenis_kartu'] }}: "{{ $pesanan['kartu'] }}"
                        </p>
                    @endif
                </div>

                <div class="text-left sm:text-right">
                    <p class="text-lg font-bold text-ink">
                        Rp {{ number_format($pesanan['harga'], 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>
    @empty
        <div class="rounded-2xl bg-white p-8 text-center text-sm text-muted">
            Belum ada pesanan masuk.
        </div>
    @endforelse
</main>

@include('admin.components.bottom-nav')
</body>
</html>
