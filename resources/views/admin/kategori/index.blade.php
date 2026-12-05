<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Admin TAC Floristry</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        blush: '#FFF7F7',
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
            <h1 class="font-serif text-xl font-bold">Kelola Kategori</h1>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.kategori.create') }}"
               class="rounded-full bg-mauve px-4 py-2 text-xs font-semibold text-white hover:opacity-90">
                + Tambah Kategori
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="rounded-full bg-pink-50 px-4 py-2 text-xs font-semibold text-mauve hover:bg-pink-100">
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>

<main class="mx-auto max-w-6xl space-y-4 px-5 pb-28 pt-6">
    @if(session('success'))
        <div class="rounded-xl bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($kategori as $item)
            <div class="rounded-2xl border border-pink-100 bg-white p-4 shadow-sm">
                @if($item->gambar)
                    <img src="{{ asset($item->gambar) }}" alt="{{ $item->nama_kategori }}"
                         class="mb-3 h-36 w-full rounded-xl object-cover">
                @endif
                <h2 class="font-semibold text-ink">{{ $item->nama_kategori }}</h2>
                <p class="mt-1 text-xs text-muted">{{ $item->deskripsi_kategori ?? '-' }}</p>
                <p class="mt-2 text-xs font-semibold text-mauve">{{ $item->produk_count }} produk</p>

                <div class="mt-4 flex gap-2">
                    <a href="{{ route('admin.kategori.edit', $item->id_kategori) }}"
                       class="flex-1 rounded-xl bg-pink-50 py-2 text-center text-xs font-semibold text-mauve">
                        Edit
                    </a>
                    <form action="{{ route('admin.kategori.destroy', $item->id_kategori) }}" method="POST"
                          onsubmit="return confirm('Hapus kategori ini?')" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full rounded-xl bg-red-50 py-2 text-xs font-semibold text-red-600">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl bg-white p-8 text-center text-sm text-muted">
                Belum ada kategori.
            </div>
        @endforelse
    </div>
</main>

@include('admin.components.bottom-nav')
</body>
</html>
