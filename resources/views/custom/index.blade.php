
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Custom Buket | TAC Floristry</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
</head>
<body>

<div class="custom-app">

    <!-- HEADER GLOBAL -->
    @include('components.header')

    <main class="custom-main">

        <!-- JUDUL HALAMAN -->
        <section class="custom-heading">

            <h1>
                Buat Buket Sesuai
                <br>
                Keinginanmu
            </h1>

            <p>
                Sentuhan personal di setiap tangkai. Rancang harmoni
                warna, jenis bingkisan, dan pesan hangatmu hari ini.
            </p>

        </section>


        <!-- LIVE PREVIEW -->
        <section class="preview-card">

            <div class="preview-label">
                <span class="live-dot"></span>
                LIVE PREVIEW TAC
            </div>

            <div class="preview-content">

                <div class="preview-flower">
                    <div class="flower-circle">
                        <i class="fa-solid fa-fan"></i>
                    </div>

                    <span id="previewFlowerName">Korean Matte Cell</span>
                </div>

                <div class="preview-details">

                    <small>Estimasi Total Biaya</small>

                    <h2 id="previewPrice">Rp 175.000</h2>

                    <div class="preview-description" id="previewDescription">
                        <i class="fa-solid fa-sparkles"></i>
                        Bunga Segar • Medium (8-10 stems) • Dusty Rose • Korean
                    </div>

                </div>

            </div>

        </section>


        <!-- PROGRESS -->
        <div class="custom-progress">
            <span id="progressBar"></span>
        </div>

        <div class="step-counter">
            <span id="stepCounter">Langkah 1 / 7</span>
        </div>


        <!-- STEP 1: KATEGORI -->
        <section class="custom-section">

            <div class="section-heading">
                <span class="step-number">1</span>

                <h2>Pilih Kategori Kreasi</h2>

                <small>Wajib</small>
            </div>

            <p class="section-description">
                Pilih pondasi utama untuk kreasi buket impianmu.
            </p>

            <div class="category-grid">

                <button type="button" class="category-option selected"
                    data-category="Bunga Segar"
                    data-description="Harum & alami"
                    data-price="0">

                    <span class="category-icon">
                        <i class="fa-solid fa-fan"></i>
                    </span>

                    <span>
                        <strong>Bunga Segar</strong>
                        <small>Harum & alami</small>
                    </span>

                </button>


                <button type="button" class="category-option"
                    data-category="Artificial"
                    data-description="Abadi tahan lama"
                    data-price="15000">

                    <span class="category-icon">
                        <i class="fa-solid fa-gift"></i>
                    </span>

                    <span>
                        <strong>Artificial</strong>
                        <small>Abadi tahan lama</small>
                    </span>

                </button>


                <button type="button" class="category-option"
                    data-category="Buket Uang"
                    data-description="Bentuk lipatan rapi"
                    data-price="25000">

                    <span class="category-icon">
                        <i class="fa-solid fa-money-bill-wave"></i>
                    </span>

                    <span>
                        <strong>Buket Uang</strong>
                        <small>Bentuk lipatan rapi</small>
                    </span>

                </button>


                <button type="button" class="category-option"
                    data-category="Buket Snack"
                    data-description="Cokelat & jajanan"
                    data-price="20000">

                    <span class="category-icon">
                        <i class="fa-solid fa-candy-cane"></i>
                    </span>

                    <span>
                        <strong>Buket Snack</strong>
                        <small>Cokelat & jajanan</small>
                    </span>

                </button>


                <button type="button" class="category-option category-wide"
                    data-category="Kombinasi Boneka Graduation"
                    data-description="Boneka kelulusan premium berbunga"
                    data-price="35000">

                    <span class="category-icon">
                        <i class="fa-solid fa-car-side"></i>
                    </span>

                    <span>
                        <strong>Kombinasi Boneka Graduation</strong>
                        <small>Boneka kelulusan premium berbunga</small>
                    </span>

                </button>

            </div>

        </section>


        <!-- STEP 2: UKURAN -->
        <section class="custom-section">

            <div class="section-heading">
                <span class="step-number">2</span>

                <h2>Ukuran</h2>

                <small>Medium</small>
            </div>

            <div class="size-options">

                <label class="size-option">

                    <input type="radio" name="size" value="Small" data-price="95000">

                    <span class="radio-circle"></span>

                    <span class="size-description">
                        <strong>Small</strong>
                    </span>

                    <strong class="size-price">Rp 95.000</strong>

                </label>


                <label class="size-option selected">

                    <input type="radio" name="size" value="Medium" data-price="175000" checked>

                    <span class="radio-circle"></span>

                    <span class="size-description">
                        <strong>Medium</strong>
                        <small>8-10 stems penuh & proporsional</small>
                    </span>

                    <span class="favorite-badge">FAVORIT</span>

                    <strong class="size-price">Rp 175.000</strong>

                </label>


                <label class="size-option">

                    <input type="radio" name="size" value="Large" data-price="285000">

                    <span class="radio-circle"></span>

                    <span class="size-description">
                        <strong>Large</strong>
                    </span>

                    <strong class="size-price">Rp 285.000</strong>

                </label>

            </div>

        </section>


        <!-- STEP 3: WARNA -->
        <section class="custom-section">

            <div class="section-heading">
                <span class="step-number">3</span>

                <h2>Palet Warna Utama</h2>

                <small id="selectedColorName">Dusty Rose</small>
            </div>

            <p class="section-description">
                Florist kami merangkai bunga dan aksen senada
                dengan palet pilihanmu.
            </p>

            <div class="color-options">

                <button type="button" class="color-option selected"
                    data-color="Dusty Rose">
                    <span class="color-circle rose">
                        <i class="fa-solid fa-check"></i>
                    </span>
                    <small>Rose</small>
                </button>

                <button type="button" class="color-option"
                    data-color="Lilac">
                    <span class="color-circle lilac"></span>
                    <small>Lilac</small>
                </button>

                <button type="button" class="color-option"
                    data-color="Sage">
                    <span class="color-circle sage"></span>
                    <small>Sage</small>
                </button>

                <button type="button" class="color-option"
                    data-color="Blue">
                    <span class="color-circle blue"></span>
                    <small>Blue</small>
                </button>

                <button type="button" class="color-option"
                    data-color="Cream">
                    <span class="color-circle cream"></span>
                    <small>Cream</small>
                </button>

                <button type="button" class="color-option"
                    data-color="White">
                    <span class="color-circle white"></span>
                    <small>White</small>
                </button>

            </div>

        </section>


        <!-- STEP 4: WRAPPING -->
        <section class="custom-section">

            <div class="section-heading">
                <span class="step-number">4</span>

                <h2>Wrapping & Pita Satin</h2>
            </div>

            <div class="form-group">

                <label>Tipe Kertas Pembungkus</label>

                <div class="wrapping-options">

                    <button type="button"
                        class="wrapping-option selected"
                        data-wrapping="Korean Matte Cellophane"
                        data-price="0">

                        <i class="fa-solid fa-layer-group"></i>
                        Korean Matte Cellophane

                    </button>

                    <button type="button"
                        class="wrapping-option"
                        data-wrapping="Kraft Vintage Paper"
                        data-price="10000">

                        <i class="fa-regular fa-file-lines"></i>
                        Kraft Vintage Paper

                    </button>

                </div>

            </div>


            <div class="form-group">

                <label>Aksen Pita Satin</label>

                <div class="ribbon-options">

                    <button type="button"
                        class="ribbon-option selected"
                        data-ribbon="Matching Tone"
                        data-price="0">

                        Matching Tone 🌟

                    </button>

                    <button type="button"
                        class="ribbon-option"
                        data-ribbon="Champagne Gold"
                        data-price="5000">

                        Champagne Gold

                    </button>

                    <button type="button"
                        class="ribbon-option"
                        data-ribbon="Burgundy Velvet"
                        data-price="10000">

                        Burgundy Velvet

                    </button>

                </div>

            </div>

        </section>


        <!-- STEP 5: BUDGET -->
        <section class="custom-section">

            <div class="section-heading">
                <span class="step-number">5</span>

                <h2>Target Budget</h2>

                <small>Fleksibel</small>
            </div>

            <p class="section-description">
                Bantu TAC meramu ornamen pelengkap sesuai
                alokasi dana yang kamu siapkan.
            </p>

            <div class="budget-options">

                <button type="button" class="budget-option"
                    data-budget="100000-150000">
                    Rp 100k - 150k
                </button>

                <button type="button" class="budget-option selected"
                    data-budget="150000-250000">
                    Rp 150k - 250k
                </button>

                <button type="button" class="budget-option"
                    data-budget="250000-500000">
                    Rp 250k - 500k
                </button>

                <button type="button" class="budget-option"
                    data-budget="custom">
                    Custom Budget ✨
                </button>

            </div>

            <div class="custom-budget-input" id="customBudgetInput">

                <label for="budgetValue">Masukkan batas maksimal budget</label>

                <input
                    type="number"
                    id="budgetValue"
                    placeholder="Contoh: 200000"
                    min="1"
                >

            </div>

            <div class="budget-limit">

                <span>Batas Maksimal</span>

                <strong id="budgetLimit">Rp 250.000</strong>

            </div>

        </section>


        <!-- STEP 6: KARTU UCAPAN -->
        <section class="custom-section">

            <div class="section-heading">
                <span class="step-number">6</span>

                <h2>Kartu Ucapan & Pesan</h2>
            </div>

            <div class="form-group">

                <label>Tema Kartu</label>

                <div class="card-theme-options">

                    <button type="button"
                        class="theme-option selected"
                        data-theme="Wisuda / Graduation">
                        🎓 Wisuda / Graduation
                    </button>

                    <button type="button"
                        class="theme-option"
                        data-theme="Ulang Tahun">
                        🎂 Ulang Tahun
                    </button>

                    <button type="button"
                        class="theme-option"
                        data-theme="Anniversary">
                        💌 Anniversary
                    </button>

                </div>

            </div>

            <div class="form-group">

                <label for="greetingMessage">Pesan Pribadi untuk Penerima</label>

                <textarea
                    id="greetingMessage"
                    maxlength="200"
                    placeholder="Tuliskan pesan manis untuk penerima... Florist kami akan menuliskannya di kartu ucapan eksklusif."
                ></textarea>

                <div class="character-counter">
                    <span>Karakter hangat & menyentuh</span>
                    <span><b id="messageCount">0</b>/200</span>
                </div>

            </div>

        </section>


        <!-- STEP 7: CATATAN -->
        <section class="custom-section">

            <div class="section-heading">
                <span class="step-number">7</span>

                <h2>Catatan Khusus</h2>

                <small>Opsional</small>
            </div>

            <textarea
                id="specialNote"
                class="special-note"
                placeholder="Contoh: Minta pita lebih panjang."
            ></textarea>

            <div class="delivery-note">

                <i class="fa-solid fa-certificate"></i>

                <p>
                    Foto hasil akhir buket akan dikirimkan via WhatsApp
                    setelah proses pengerjaan selesai.
                </p>

            </div>

        </section>


        <!-- INSPIRASI -->
        <section class="inspiration-section">

            <div class="inspiration-heading">
                <h2>Inspirasi Kreasi Terbaru</h2>
                <span>#BloomifyAtelier</span>
            </div>

            <div class="inspiration-grid">

                <article class="inspiration-card">

                    <img
                        src="https://images.unsplash.com/photo-1523438885200-e635ba2c371e?w=500&q=85"
                        alt="Mawar Pastel Chic"
                    >

                    <h3>Mawar Pastel Chic</h3>
                    <p>Rp 215.000</p>

                </article>


                <article class="inspiration-card">

                    <img
                        src="https://images.unsplash.com/photo-1563241527-3004b7be0ffd?w=500&q=85"
                        alt="Money Harmony"
                    >

                    <h3>Money Harmony</h3>
                    <p>Rp 245.000</p>

                </article>


                <article class="inspiration-card">

                    <img
                        src="https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=500&q=85"
                        alt="Graduation Bloom"
                    >

                    <h3>Graduation Bloom</h3>
                    <p>Rp 260.000</p>

                </article>

            </div>

        </section>

    </main>


    <!-- STICKY CHECKOUT -->
    <div class="custom-checkout">

        <div class="checkout-total">

            <small>TOTAL ESTIMASI</small>

            <strong id="checkoutPrice">Rp 175.000</strong>

        </div>

        <button type="button" id="orderCustomButton">
            Pesan Buket Sekarang
            <i class="fa-solid fa-arrow-right"></i>
        </button>

    </div>


    <!-- BOTTOM NAVIGATION -->
    @include('components.bottom-nav')


    <!-- TOAST -->
    <div class="custom-toast" id="customToast">
        <i class="fa-solid fa-circle-check"></i>
        <span id="customToastMessage"></span>
    </div>

</div>


<script src="{{ asset('js/custom.js') }}" defer></script>

</body>
</html>
