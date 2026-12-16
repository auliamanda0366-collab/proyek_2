
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TAC Floristry | Handmade Buket</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
</head>

<body>

<div class="container">

    @include('components.header', ['showCart' => true])

    @if(session('success'))
        <div style="margin: 0 5% 18px; padding: 13px 18px; border-radius: 16px; background: #e4f5e8; color: #26733b; font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- HERO -->
    <section class="hero">

        <div class="hero-content">

            <span class="tagline">
                Spesial untuk Momen Berartimu 🌸
            </span>

            <h1>
                Buket Cantik <em>Handmade</em>
                untuk Momen Tak Terlupakan
            </h1>

            <p>
                Rangkaian bunga segar, buket uang, buket snack
                & buket custom dengan cinta dari artisan lokal kami.
            </p>

            <div class="hero-buttons">

                <a href="#produk" class="btn btn-primary">
                    Lihat Koleksi
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

                <a href="#kategori" class="btn btn-secondary">
                    <i class="fa-solid fa-palette"></i>
                    Pilih Kategori
                </a>

            </div>

        </div>

        <div class="hero-image">

            <img
                src="{{ asset('images/beranda.png') }}"
                alt="Buket Handmade"
            >

        </div>

    </section>

    <!-- KATEGORI -->
    <section class="section" id="kategori">

        <div class="section-header">

            <div>
                <p class="section-subtitle">
                    Kategori Pilihan
                </p>

                <h2>
                    Pilih Buket Favoritmu
                </h2>
            </div>

            <a href="#produk" class="see-all">
                Lihat Produk
                <i class="fa-solid fa-angle-right"></i>
            </a>

        </div>

        <div class="category-list">

            @forelse ($kategori as $item)

                @php
                    $namaKategori = strtolower(trim($item->nama_kategori));

                    // Menentukan gambar berdasarkan nama kategori
                    if (str_contains($namaKategori, 'bunga')) {
                        $gambarKategori = 'images/buket bunga.jpg';

                    } elseif (str_contains($namaKategori, 'uang')) {
                        $gambarKategori = 'images/buket uang 3.jpeg';

                    } elseif (str_contains($namaKategori, 'snack')) {
                        $gambarKategori = 'images/buket snack.jpeg';

                    } else {
                        // Menggunakan gambar bawaan jika kategori tidak cocok
                        $gambarKategori = $item->gambar;
                    }
                @endphp

                <a href="#produk" class="category-card">

                    <img
                        src="{{ asset($gambarKategori) }}"
                        alt="{{ $item->nama_kategori }}"
                        loading="lazy"
                    >

                    <h3>
                        {{ $item->nama_kategori }}
                    </h3>

                    <p>
                        {{ $item->deskripsi_kategori }}
                    </p>

                </a>

            @empty

                <p>Belum ada kategori tersedia.</p>

            @endforelse

        </div>

    </section>

    <!-- PRODUK TERLARIS -->
    <section class="section" id="produk">

        <div class="section-header">

            <div>
                <p class="section-subtitle">
                    Paling Digemari
                </p>

                <h2>
                    Koleksi Terlaris
                </h2>
            </div>

            <a href="{{ route('produk.index') }}" class="see-all">
                Lihat Semua
                <i class="fa-solid fa-angle-right"></i>
            </a>

        </div>

        <div class="product-list">

            @forelse ($produk as $item)

                @php
                    $varianHarga = ($varianHargaMap[$item->id_produk] ?? null)
                        ?: \App\Support\ProdukVarianHarga::getForProduk($item);
                @endphp

                <a href="{{ route('produk.index') }}" class="product-card">

                    <img
                        src="{{ asset($item->gambar ?: 'images/bunga-1.jpg') }}"
                        alt="{{ $item->nama_produk }}"
                    >

                    <div class="product-info">

                        <h3>
                            {{ $item->nama_produk }}
                        </h3>

                        <p>
                            {{ \App\Support\ProdukVarianHarga::formatRange($varianHarga) }}
                        </p>

                        <small style="display:block; margin-top:4px; font-size:11px; color:#8b777c; font-weight:600;">
                            Small &bull; Medium &bull; Large
                        </small>

                    </div>

                </a>

            @empty

                <p>
                    Belum ada produk yang tersedia.
                </p>

            @endforelse

        </div>

    </section>

    <!-- WHATSAPP -->
    <a
        href="https://wa.me/6289661159171"
        target="_blank"
        class="whatsapp"
    >

        <i class="fa-brands fa-whatsapp"></i>

        Tanya Admin via WA

    </a>

    @include('components.bottom-nav')

</div>

</body>
</html>