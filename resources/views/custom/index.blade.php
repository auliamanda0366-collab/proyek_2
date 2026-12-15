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
@php
    $cfg = $customConfig ?? \App\Support\CustomBuketConfig::load();
    $categories = collect($cfg['categories'] ?? [])->filter(fn ($i) => ($i['active'] ?? true))->values();
    $sizes = collect($cfg['sizes'] ?? [])->filter(fn ($i) => ($i['active'] ?? true))->values();
    $colors = collect($cfg['colors'] ?? [])->filter(fn ($i) => ($i['active'] ?? true))->values();
    $wrappings = collect($cfg['wrappings'] ?? [])->filter(fn ($i) => ($i['active'] ?? true))->values();
    $ribbons = collect($cfg['ribbons'] ?? [])->filter(fn ($i) => ($i['active'] ?? true))->values();
    $budgets = collect($cfg['budgets'] ?? [])->filter(fn ($i) => ($i['active'] ?? true))->values();
    $themes = collect($cfg['themes'] ?? [])->filter(fn ($i) => ($i['active'] ?? true))->values();
    $inspirations = collect($cfg['inspirations'] ?? [])->filter(fn ($i) => ($i['active'] ?? true))->values();

    $defaultSizeIdx = $sizes->search(fn ($s) => !empty($s['favorite']));
    if ($defaultSizeIdx === false) {
        $defaultSizeIdx = 0;
    }

    $defaultBudgetIdx = $budgets->count() > 1 ? 1 : 0;
    $defaultBudgetMax = (int) ($budgets->get($defaultBudgetIdx)['max'] ?? 250000);
    $defaultSizeName = $sizes->get($defaultSizeIdx)['name'] ?? 'Medium';
    $defaultColorName = $colors->first()['name'] ?? 'Dusty Rose';
    $defaultWrappingName = $wrappings->first()['name'] ?? 'Korean Matte Cellophane';
    $defaultCategoryName = $categories->first()['name'] ?? 'Bunga Segar';
@endphp

<div class="custom-app"
     data-cart-url="{{ route('keranjang.index') }}"
     data-image-base="{{ asset('images') }}">

    <!-- HEADER GLOBAL -->
    @include('components.header', ['showCart' => true])

    <main class="custom-main">

        <!-- JUDUL HALAMAN -->
        <section class="custom-heading">
            <a href="{{ route('produk.index') }}"
               style="display:inline-flex;align-items:center;gap:7px;margin-bottom:12px;padding:7px 14px;border-radius:999px;background:#fff0f2;color:#98465D;font-size:12px;font-weight:700;text-decoration:none;border:1px solid #f1d4dc;">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Katalog</span>
            </a>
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
                    <span id="previewFlowerName">{{ $defaultWrappingName }}</span>
                </div>

                <div class="preview-details">
                    <small>Estimasi Total Biaya</small>
                    <h2 id="previewPrice">Rp {{ number_format($defaultBudgetMax, 0, ',', '.') }}</h2>
                    <div class="preview-description" id="previewDescription">
                        <i class="fa-solid fa-sparkles"></i>
                        {{ $defaultCategoryName }} • {{ $defaultSizeName }} • {{ $defaultColorName }} • {{ $defaultWrappingName }}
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
                @foreach($categories as $idx => $cat)
                    <button type="button"
                            class="category-option {{ $idx === 0 ? 'selected' : '' }}"
                            data-category="{{ $cat['name'] }}"
                            data-description="{{ $cat['description'] ?? '' }}"
                            data-price="0">
                        <span class="category-icon">
                            <i class="fa-solid {{ $cat['icon'] ?? 'fa-fan' }}"></i>
                        </span>
                        <span>
                            <strong>{{ $cat['name'] }}</strong>
                            @if(!empty($cat['description']))
                                <small>{{ $cat['description'] }}</small>
                            @endif
                        </span>
                    </button>
                @endforeach

                <button type="button"
                        class="category-option {{ $categories->isEmpty() ? 'selected' : '' }}"
                        data-category="custom"
                        data-description="Sesuai keinginanmu"
                        data-price="0">
                    <span class="category-icon">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </span>
                    <span>
                        <strong>Custom Kreasi ✨</strong>
                        <small>Tulis isi buket sendiri</small>
                    </span>
                </button>
            </div>

            <div class="custom-field-box" id="customCategoryInput">
                <label for="customCategoryValue">Tuliskan kategori / isi buket yang kamu mau</label>
                <input type="text"
                       id="customCategoryValue"
                       placeholder="Contoh: Buket Skincare, Polaroid + Cokelat, 15 Lembar Uang">
            </div>
        </section>

        <!-- STEP 2: UKURAN -->
        <section class="custom-section">
            <div class="section-heading">
                <span class="step-number">2</span>
                <h2>Ukuran</h2>
                <small id="selectedSizeName">{{ $defaultSizeName }}</small>
            </div>

            <div class="size-options">
                @foreach($sizes as $idx => $size)
                    @php
                        $isDefaultSize = ($idx === $defaultSizeIdx);
                        $isCustomSize = !empty($size['is_custom']) || str_contains(strtolower((string) ($size['name'] ?? '')), 'custom');
                    @endphp
                    <label class="size-option {{ $isDefaultSize ? 'selected' : '' }}">
                        <input type="radio"
                               name="size"
                               value="{{ $size['name'] }}"
                               data-is-custom="{{ $isCustomSize ? '1' : '0' }}"
                               {{ $isDefaultSize ? 'checked' : '' }}>
                        <span class="radio-circle"></span>
                        <span class="size-description">
                            <strong>{{ $size['name'] }}</strong>
                            @if(!empty($size['description']))
                                <small>{{ $size['description'] }}</small>
                            @endif
                        </span>
                        @if(!empty($size['favorite']))
                            <span class="favorite-badge">FAVORIT</span>
                        @endif
                    </label>
                @endforeach
            </div>

            <div class="custom-field-box" id="customSizeInput">
                <label for="customSizeValue">Tuliskan ukuran buket yang kamu inginkan</label>
                <input type="text"
                       id="customSizeValue"
                       placeholder="Contoh: Tinggi 50 cm, lebar 35 cm, atau 25 tangkai bunga">
            </div>
        </section>

        <!-- STEP 3: WARNA -->
        <section class="custom-section">
            <div class="section-heading">
                <span class="step-number">3</span>
                <h2>Palet Warna Utama</h2>
                <small id="selectedColorName">{{ $defaultColorName }}</small>
            </div>

            <p class="section-description">
                Florist kami merangkai bunga dan aksen senada
                dengan palet pilihanmu.
            </p>

            <div class="color-options">
                @foreach($colors as $idx => $color)
                    <button type="button"
                            class="color-option {{ $idx === 0 ? 'selected' : '' }}"
                            data-color="{{ $color['name'] }}">
                        <span class="color-circle" style="background: {{ $color['hex'] ?? '#d998a7' }}; border: 1px solid #ead8dc;">
                            @if($idx === 0)
                                <i class="fa-solid fa-check"></i>
                            @endif
                        </span>
                        <small>{{ $color['label'] ?? $color['name'] }}</small>
                    </button>
                @endforeach

                <button type="button"
                        class="color-option {{ $colors->isEmpty() ? 'selected' : '' }}"
                        data-color="custom">
                    <span class="color-circle rainbow"></span>
                    <small>Custom</small>
                </button>
            </div>

            <div class="custom-field-box" id="customColorInput">
                <label for="customColorValue">Pilih atau tuliskan kombinasi warna yang diinginkan</label>
                <div class="color-picker-row">
                    <input type="color" id="customColorPicker" value="#d4778a" title="Pilih warna utama">
                    <input type="text"
                           id="customColorValue"
                           placeholder="Contoh: Hitam & Gold, Maroon Cream, Pastel Mix">
                </div>
            </div>
        </section>

        <!-- STEP 4: WRAPPING & PITA -->
        <section class="custom-section">
            <div class="section-heading">
                <span class="step-number">4</span>
                <h2>Wrapping &amp; Pita Satin</h2>
            </div>

            <div class="form-group">
                <label>Tipe Kertas Pembungkus</label>

                <div class="wrapping-options">
                    @foreach($wrappings as $idx => $wrap)
                        <button type="button"
                                class="wrapping-option {{ $idx === 0 ? 'selected' : '' }}"
                                data-wrapping="{{ $wrap['name'] }}"
                                data-price="0">
                            <i class="fa-solid fa-layer-group"></i>
                            {{ $wrap['name'] }}
                        </button>
                    @endforeach

                    <button type="button"
                            class="wrapping-option {{ $wrappings->isEmpty() ? 'selected' : '' }}"
                            data-wrapping="custom"
                            data-price="0">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        Custom Wrapping ✨
                    </button>
                </div>

                <div class="custom-field-box" id="customWrappingInput">
                    <label for="customWrappingValue">Tuliskan jenis / warna kertas wrapping yang diinginkan</label>
                    <input type="text"
                           id="customWrappingValue"
                           placeholder="Contoh: Tile Jaring Putih, Kertas Hitam List Gold, Box Mika">
                </div>
            </div>

            <div class="form-group">
                <label>Aksen Pita Satin</label>

                <div class="ribbon-options">
                    @foreach($ribbons as $idx => $rib)
                        <button type="button"
                                class="ribbon-option {{ $idx === 0 ? 'selected' : '' }}"
                                data-ribbon="{{ $rib['name'] }}"
                                data-price="0">
                            {{ $rib['name'] }}
                        </button>
                    @endforeach

                    <button type="button"
                            class="ribbon-option {{ $ribbons->isEmpty() ? 'selected' : '' }}"
                            data-ribbon="custom"
                            data-price="0">
                        Custom Pita ✨
                    </button>
                </div>

                <div class="custom-field-box" id="customRibbonInput">
                    <label for="customRibbonValue">Tuliskan model / warna pita yang diinginkan</label>
                    <input type="text"
                           id="customRibbonValue"
                           placeholder="Contoh: Pita Organza Putih, Pita Hitam Polos, Pita Sablon Nama">
                </div>
            </div>
        </section>

        <!-- STEP 5: TARGET BUDGET -->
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
                @foreach($budgets as $idx => $bud)
                    <button type="button"
                            class="budget-option {{ $idx === $defaultBudgetIdx ? 'selected' : '' }}"
                            data-budget="{{ (int) $bud['min'] }}-{{ (int) $bud['max'] }}">
                        {{ $bud['label'] }}
                    </button>
                @endforeach

                <button type="button"
                        class="budget-option {{ $budgets->isEmpty() ? 'selected' : '' }}"
                        data-budget="custom">
                    Custom Budget ✨
                </button>
            </div>

            <div class="custom-budget-input" id="customBudgetInput">
                <label for="budgetValue">Masukkan target budget</label>
                <input type="number"
                       id="budgetValue"
                       placeholder="Contoh: 200000"
                       min="1">
            </div>

            <div class="budget-limit">
                <span>Harga Sesuai Target Budget</span>
                <strong id="budgetLimit">Rp {{ number_format($defaultBudgetMax, 0, ',', '.') }}</strong>
            </div>
        </section>

        <!-- STEP 6: KARTU UCAPAN -->
        <section class="custom-section">
            <div class="section-heading">
                <span class="step-number">6</span>
                <h2>Kartu Ucapan &amp; Pesan</h2>
            </div>

            <div class="form-group">
                <label>Tema Kartu</label>

                <div class="card-theme-options">
                    @foreach($themes as $idx => $theme)
                        <button type="button"
                                class="theme-option {{ $idx === 0 ? 'selected' : '' }}"
                                data-theme="{{ $theme['name'] }}">
                            {{ ($theme['emoji'] ?? '✨') }} {{ $theme['name'] }}
                        </button>
                    @endforeach

                    <button type="button"
                            class="theme-option {{ $themes->isEmpty() ? 'selected' : '' }}"
                            data-theme="custom">
                        ✨ Custom Tema
                    </button>
                </div>

                <div class="custom-field-box" id="customThemeInput">
                    <label for="customThemeValue">Tuliskan tema kartu ucapan</label>
                    <input type="text"
                           id="customThemeValue"
                           placeholder="Contoh: Sempro, Sidang Skripsi, Lamaran, Thank You, Cepat Sembuh">
                </div>
            </div>

            <div class="form-group">
                <label for="greetingMessage">Pesan Pribadi untuk Penerima</label>

                <textarea id="greetingMessage"
                          maxlength="200"
                          placeholder="Tuliskan pesan manis untuk penerima... Florist kami akan menuliskannya di kartu ucapan eksklusif."></textarea>

                <div class="character-counter">
                    <span>Karakter hangat &amp; menyentuh</span>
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

            <textarea id="specialNote"
                      class="special-note"
                      placeholder="Contoh: Minta pita lebih panjang."></textarea>

            <div class="delivery-note">
                <i class="fa-solid fa-certificate"></i>
                <p>
                    Foto hasil akhir buket akan dikirimkan via WhatsApp
                    setelah proses pengerjaan selesai.
                </p>
            </div>
        </section>

        <!-- INSPIRASI -->
        @if($inspirations->isNotEmpty())
            <section class="inspiration-section">
                <div class="inspiration-heading">
                    <h2>Inspirasi Kreasi Terbaru</h2>
                    <span>#TACFloristry</span>
                </div>

                <div class="inspiration-grid">
                    @foreach($inspirations as $insp)
                        @php
                            $inspImg = str_starts_with($insp['image'] ?? '', 'http')
                                ? $insp['image']
                                : asset($insp['image'] ?? 'images/bunga-1.jpg');
                        @endphp
                        <article class="inspiration-card">
                            <img src="{{ $inspImg }}" alt="{{ $insp['title'] ?? 'Inspirasi Buket' }}">
                            <h3>{{ $insp['title'] ?? 'Kreasi Buket' }}</h3>
                            <p>Rp {{ number_format($insp['price'] ?? 0, 0, ',', '.') }}</p>
                            @if(!empty($insp['description']))
                                <small class="inspiration-desc">{{ $insp['description'] }}</small>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

    </main>

    <!-- STICKY CHECKOUT -->
    <div class="custom-checkout">
        <div class="checkout-total">
            <small>TOTAL ESTIMASI</small>
            <strong id="checkoutPrice">Rp {{ number_format($defaultBudgetMax, 0, ',', '.') }}</strong>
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
