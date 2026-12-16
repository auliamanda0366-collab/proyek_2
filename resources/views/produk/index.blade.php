
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Katalog Produk | TAC Floristry</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/produk.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
</head>

<body>

<div class="app">

   <!-- HEADER GLOBAL -->
@include('components.header', ['showCart' => true])


    <main class="main-content">

        <!-- JUDUL -->
        <section class="catalog-heading">
            <span class="eyebrow">✧ ARTISANAL FLORISTRY</span>

            <h1>Katalog Buket TAC Floristry</h1>

            <p>
                Temukan buket istimewa buatan tangan untuk
                setiap momen spesialmu.
            </p>
        </section>

        <!-- TOMBOL CUSTOM BUKET -->
        <section class="catalog-custom-banner">
            <div class="catalog-custom-info">
                <div class="catalog-custom-icon">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                </div>
                <div class="catalog-custom-text">
                    <h2>Ingin Buket Sesuai Keinginanmu?</h2>
                    <p>Rancang warna, ukuran, wrapping, pita, hingga target budget sendiri.</p>
                </div>
            </div>

            <a href="{{ route('custom.index') }}" class="catalog-custom-btn">
                <span>Buat Custom Buket</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </section>


        <!-- SEARCH -->
        <section class="search-section">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="searchInput"
                    placeholder="Cari nama buket..."
                >
            </div>
        </section>


        <!-- FILTER KATEGORI -->
        <section class="filter-section">
            <div class="category-filters">

                <button class="filter-chip active" data-category="all">
                    Semua
                </button>

                @foreach ($kategori as $item)
                    <button
                        class="filter-chip"
                        data-category="{{ $item->id_kategori }}"
                    >
                        {{ $item->nama_kategori }}
                    </button>
                @endforeach

            </div>
        </section>


        <!-- TOOLBAR -->
        <section class="product-toolbar">
            <div class="product-count">
                <span class="count-dot"></span>

                <span id="productCount">
                    Menampilkan {{ $produk->count() }} Produk
                </span>
            </div>

            <div class="sort-box">
                <label>Urutkan:</label>

                <select id="sortProduct">
                    <option value="popular">Default</option>
                    <option value="low">Harga Terendah</option>
                    <option value="high">Harga Tertinggi</option>
                    <option value="az">Nama A-Z</option>
                </select>
            </div>
        </section>


        <!-- DAFTAR PRODUK -->
        <section class="product-grid" id="produk">

            @forelse ($produk as $item)
                @php
                    $varianHarga = ($varianHargaMap[$item->id_produk] ?? null) ?: \App\Support\ProdukVarianHarga::getForProduk($item);
                    $minHarga = \App\Support\ProdukVarianHarga::minPrice($varianHarga);
                @endphp

                <article
                    class="product-card"
                    data-category="{{ $item->id_kategori }}"
                    data-name="{{ strtolower($item->nama_produk) }}"
                    data-description="{{ strtolower($item->deskripsi_produk ?? '') }}"
                    data-price="{{ $minHarga }}"
                >

                    <div class="product-image">

         <img
                    src="{{ asset($item->gambar ?: 'images/bunga-1.jpg') }}"
                    alt="{{ $item->nama_produk }}"
                >

        </div>


                    <div class="product-info">

                        <div class="product-category">
                            {{ $item->kategori->nama_kategori ?? 'Buket Pilihan' }}
                        </div>

                        <h3>{{ $item->nama_produk }}</h3>

                        <p class="product-description">
                            {{ \Illuminate\Support\Str::limit($item->deskripsi_produk, 55) }}
                        </p>


                        <!-- HARGA & VARIAN 3 UKURAN -->
                        <div class="product-price">
                            {{ \App\Support\ProdukVarianHarga::formatRange($varianHarga) }}
                        </div>

                        <div class="product-size-list" aria-label="Pilihan ukuran dan harga">
                            <span class="product-size-pill">
                                <strong>S</strong>
                                <span>Rp{{ number_format($varianHarga['small'], 0, ',', '.') }}</span>
                            </span>
                            <span class="product-size-pill">
                                <strong>M</strong>
                                <span>Rp{{ number_format($varianHarga['medium'], 0, ',', '.') }}</span>
                            </span>
                            <span class="product-size-pill">
                                <strong>L</strong>
                                <span>Rp{{ number_format($varianHarga['large'], 0, ',', '.') }}</span>
                            </span>
                        </div>


                        <!-- TOMBOL DETAIL -->
                        <button
                            type="button"
                            class="detail-button"
                            onclick="showProductDetail(this)"

                            data-id="{{ $item->id_produk }}"
                            data-name="{{ $item->nama_produk }}"
                            data-category="{{ $item->kategori->nama_kategori ?? 'Buket Pilihan' }}"
                            data-description="{{ $item->deskripsi_produk }}"
                            data-price="{{ $minHarga }}"
                            data-price-small="{{ $varianHarga['small'] }}"
                            data-price-medium="{{ $varianHarga['medium'] }}"
                            data-price-large="{{ $varianHarga['large'] }}"
                            data-image="{{ asset($item->gambar ?: 'images/bunga-1.jpg') }}"
                        >
                            <i class="fa-regular fa-eye"></i>
                            Pilih Ukuran &amp; Detail
                        </button>

                    </div>

                </article>

            @empty

                <p>Belum ada produk tersedia.</p>

            @endforelse

        </section>


        <p class="no-result" id="noResult" style="display:none;">
            Produk tidak ditemukan.
        </p>

    </main>


    <!-- POPUP DETAIL PRODUK -->
    <div class="product-modal" id="productModal">

        <div class="modal-overlay" onclick="closeProductDetail()"></div>

        <div class="modal-content">

            <button
                class="modal-close"
                type="button"
                onclick="closeProductDetail()"
            >
                <i class="fa-solid fa-xmark"></i>
            </button>


            <div class="modal-image">
                <img id="modalImage" src="" alt="Foto Produk">
            </div>


            <div class="modal-body">

                <span class="modal-category" id="modalCategory"></span>

                <h2 id="modalName"></h2>

                <div class="modal-price-wrap">
                    <div class="modal-price" id="modalPrice"></div>
                    <span class="modal-selected-size-badge" id="modalSelectedSizeLabel">Ukuran Small</span>
                </div>

                <div class="modal-divider"></div>

                <!-- PILIH UKURAN (SMALL, MEDIUM, LARGE) -->
                <div class="modal-size-section">
                    <h3>Pilih Ukuran Buket</h3>
                    <div class="modal-size-options" role="group" aria-label="Pilih ukuran buket">
                        <button
                            type="button"
                            class="modal-size-btn active"
                            data-size="Small"
                            aria-pressed="true"
                            onclick="selectModalSize('Small')"
                        >
                            <span class="size-name">Small</span>
                            <span class="size-price" id="sizePriceSmall">Rp0</span>
                        </button>

                        <button
                            type="button"
                            class="modal-size-btn"
                            data-size="Medium"
                            aria-pressed="false"
                            onclick="selectModalSize('Medium')"
                        >
                            <span class="size-name">Medium</span>
                            <span class="size-price" id="sizePriceMedium">Rp0</span>
                        </button>

                        <button
                            type="button"
                            class="modal-size-btn"
                            data-size="Large"
                            aria-pressed="false"
                            onclick="selectModalSize('Large')"
                        >
                            <span class="size-name">Large</span>
                            <span class="size-price" id="sizePriceLarge">Rp0</span>
                        </button>
                    </div>
                </div>

                <div class="modal-divider"></div>


                <!-- INFORMASI PRODUK -->
                <div class="modal-info-row">

                    <div class="modal-info-item">
                        <i class="fa-solid fa-circle-check"></i>

                        <div>
                            <small>Ketersediaan</small>
                            <strong id="modalStatus">Tersedia</strong>
                        </div>
                    </div>

                </div>


                <div class="modal-divider"></div>


                <!-- DESKRIPSI -->
                <div class="modal-description">
                    <h3>Deskripsi Produk</h3>
                    <p id="modalDescription"></p>
                </div>


                <!-- JUMLAH PRODUK -->
                <div class="modal-quantity-section">

                    <h3>Jumlah Buket</h3>

                    <div class="quantity-control">

                        <button
                            type="button"
                            onclick="changeModalQty(-1)"
                            id="minusButton"
                        >
                            −
                        </button>

                        <span id="modalQty">1</span>

                        <button
                            type="button"
                            onclick="changeModalQty(1)"
                            id="plusButton"
                        >
                            +
                        </button>

                    </div>

                </div>


                <!-- TAMBAH KERANJANG -->
                <button
                    type="button"
                    class="add-cart-button"
                    id="addCartButton"
                    onclick="addToCart()"
                >
                    <i class="fa-solid fa-cart-plus"></i>
                    Tambah ke Keranjang
                </button>

            </div>

        </div>

    </div>


    <!-- BOTTOM NAVIGATION -->
   @include('components.bottom-nav')

</div>

    <!-- NOTIFIKASI BERHASIL -->
    <div id="toastNotification" class="toast-notification">
        <div class="toast-icon">
            <i class="fas fa-check"></i>
        </div>
    
        <div class="toast-content">
            <strong id="toastTitle">Berhasil!</strong>
            <p id="toastMessage">Produk berhasil ditambahkan ke keranjang.</p>
        </div>
    
        <button type="button" class="toast-close" onclick="hideToast()">
            <i class="fas fa-times"></i>
        </button>
    
        <div class="toast-progress"></div>
    </div>

    <script src="{{ asset('js/produk.js') }}"></script>

</body>
</html>
