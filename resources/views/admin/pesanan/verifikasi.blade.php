<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran - TAC Floristry</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #fff9f9;
            color: #30272a;
        }

        .container {
            max-width: 650px;
            margin: auto;
            padding: 20px 25px 40px;
        }

        /* HEADER */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .back {
            text-decoration: none;
            color: #30272a;
            font-size: 27px;
        }

        .logo {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: #fce9ed;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: #87445b;
            font-size: 16px;
        }

        .notification {
            position: relative;
            font-size: 22px;
        }

        .notification span {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #98485e;
            color: white;
            font-size: 11px;
            border-radius: 50%;
            padding: 3px 6px;
        }

        /* TITLE */
        .page-title {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
        }

        .page-title h1 {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
        }

        .status {
            background: #d9ead7;
            color: #52704f;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        /* CARD */
        .card {
            background: #fff;
            border-radius: 27px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 18px rgba(100, 60, 70, 0.035);
        }

        .card h2 {
            font-size: 19px;
            margin-bottom: 24px;
            text-align: center;
        }

        .info-group {
            margin-bottom: 17px;
        }

        .info-group label {
            display: block;
            font-size: 13px;
            color: #70666a;
            margin-bottom: 9px;
        }

        .info-value {
            background: #fff0f2;
            border-radius: 30px;
            padding: 14px 18px;
            font-size: 16px;
        }

        .highlight {
            color: #98485e;
            font-weight: 700;
        }

        /* BUKTI TRANSFER */
        .proof-box {
            background: #fff0f2;
            border-radius: 25px;
            padding: 17px;
        }

        .proof-heading {
            font-weight: 600;
            margin-bottom: 6px;
        }

        .proof-description {
            font-size: 14px;
            color: #70666a;
            line-height: 1.6;
        }

        .uploaded {
            background: #d9ead7;
            color: #52704f;
            padding: 4px 9px;
            border-radius: 15px;
            font-size: 12px;
        }

        .proof-image {
            width: 100%;
            height: 220px;
            margin: 15px 0;
            border-radius: 18px;
            background: #f9e8eb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #987e84;
            overflow: hidden;
        }

        .proof-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .transfer-detail {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 12px;
            font-size: 14px;
        }

        .transfer-detail span:first-child {
            color: #70666a;
        }

        .reminder {
            background: #fff0f2;
            padding: 17px;
            border-radius: 20px;
            margin-top: 15px;
            line-height: 1.6;
        }

        .reminder p {
            font-size: 14px;
            color: #70666a;
            margin-top: 7px;
        }

        /* RINGKASAN PESANAN */
        .product {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #eadfe1;
        }

        .product img {
            width: 85px;
            height: 85px;
            border-radius: 17px;
            object-fit: cover;
            background: #f9e8eb;
        }

        .product-info {
            flex: 1;
        }

        .product-info h3 {
            font-size: 15px;
            margin-bottom: 5px;
        }

        .product-info p {
            color: #70666a;
            font-size: 13px;
            line-height: 1.5;
        }

        .product-price {
            color: #98485e;
            font-weight: 700;
            white-space: nowrap;
            font-size: 15px;
        }

        .subtotal,
        .total {
            display: flex;
            justify-content: space-between;
            margin-top: 18px;
        }

        .total {
            font-size: 20px;
            font-weight: 700;
        }

        .total strong {
            color: #98485e;
            font-family: 'Playfair Display', serif;
        }

        /* VERIFIKASI */
        .question {
            background: #fff0f2;
            padding: 17px;
            border-radius: 22px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .question p {
            font-size: 14px;
            color: #70666a;
            margin-top: 8px;
        }

        .button-group {
            display: flex;
            gap: 12px;
        }

        .btn {
            flex: 1;
            border: none;
            padding: 15px;
            border-radius: 35px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-accept {
            background: #98485e;
            color: white;
        }

        .btn-reject {
            background: white;
            color: #98485e;
            border: 1px solid #e4dadd;
        }

        .guarantee {
            text-align: center;
            color: #70666a;
            font-size: 12px;
            margin-top: 20px;
        }

        @media (max-width: 480px) {
            .container {
                padding: 16px 15px 30px;
            }

            .card {
                padding: 20px 17px;
            }

            .page-title h1 {
                font-size: 22px;
            }

            .product img {
                width: 70px;
                height: 70px;
            }

            .product-price {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <!-- HEADER -->
    <header class="header">
        <a href="{{ route('admin.pesanan.index') }}" class="back">←</a>

        <div class="logo">TAC</div>

        <div class="notification">
            ♧
            <span>4</span>
        </div>
    </header>

    <!-- JUDUL -->
    <div class="page-title">
        <h1>Verifikasi Pembayaran</h1>
        <span class="status">Menunggu verifikasi</span>
    </div>

    <!-- INFORMASI PEMBAYARAN -->
    <section class="card">
        <h2>Informasi Pembayaran</h2>

        <div class="info-group">
            <label>NOMOR PESANAN</label>
            <div class="info-value">#ORD-240524-001</div>
        </div>

        <div class="info-group">
            <label>METODE PEMBAYARAN</label>
            <div class="info-value">Transfer Bank (No. Rek)</div>
        </div>

        <div class="info-group">
            <label>TOTAL PEMBAYARAN</label>
            <div class="info-value highlight">Rp 400.000</div>
        </div>

        <div class="info-group">
            <label>STATUS PEMBAYARAN</label>
            <div class="info-value highlight">Menunggu verifikasi</div>
        </div>
    </section>

    <!-- BUKTI PEMBAYARAN -->
    <section class="card">
        <h2>Bukti Pembayaran</h2>

        <div class="proof-box">
            <div class="proof-heading">Bukti transfer dari Bank BCA</div>

            <div class="proof-description">
                Diunggah pada 24 Mei 2028 • 09:42
                <span class="uploaded">Sudah diunggah</span>
                WIB
            </div>

            <div class="proof-image">
                <!-- Ganti dengan gambar bukti transfer -->
                <span>Gambar Bukti Transfer</span>
            </div>

            <div class="transfer-detail">
                <span>Nomor rekening</span>
                <strong>1234-5678-9012</strong>
            </div>

            <div class="transfer-detail">
                <span>Nama pengirim</span>
                <strong>Lintang</strong>
            </div>

            <div class="transfer-detail">
                <span>Waktu transfer</span>
                <strong>09:42 WIB</strong>
            </div>
        </div>

        <div class="reminder">
            <strong>Periksa sebelum verifikasi</strong>
            <p>
                Pastikan nominal, nama pengirim, dan waktu transfer
                sesuai dengan pesanan sebelum melakukan verifikasi.
            </p>
        </div>
    </section>

    <!-- RINGKASAN PESANAN -->
    <section class="card">
        <h2>Ringkasan Pesanan</h2>

        <div class="product">
            <img src="{{ asset('images/sweet-pink-rose.jpg') }}" alt="Sweet Pink Rose">

            <div class="product-info">
                <h3>Sweet Pink Rose Harmony</h3>
                <p>Medium • Soft Pink Wrapping</p>
                <p>Free Kartu Ucapan Kaligrafi</p>
            </div>

            <div class="product-price">Rp 185.000</div>
        </div>

        <div class="product">
            <img src="{{ asset('images/snack-doll.jpg') }}" alt="Custom Snack">

            <div class="product-info">
                <h3>Custom Snack & Doll Bouquet</h3>
                <p>Large • Wisuda Bear + KitKat</p>
                <p>Premium Finishing Satin</p>
            </div>

            <div class="product-price">Rp 215.000</div>
        </div>

        <div class="subtotal">
            <span>Subtotal Produk (2)</span>
            <span>Rp 400.000</span>
        </div>

        <div class="total">
            <span>Total Pembayaran</span>
            <strong>Rp 400.000</strong>
        </div>
    </section>

    <!-- VERIFIKASI -->
    <section class="card">
        <h2>Verifikasi Pembayaran</h2>

        <div class="question">
            <strong>Apakah bukti pembayaran sudah sesuai?</strong>
            <p>
                Pilih menerima jika nominal, nama pengirim, dan waktu
                transfer cocok dengan pesanan. Pilih tolak jika ada
                ketidaksesuaian.
            </p>
        </div>

        <div class="button-group">
            <button type="button" class="btn btn-accept"
                onclick="alert('Fitur penerimaan pembayaran akan dihubungkan ke database.')">
                Terima
            </button>

            <button type="button" class="btn btn-reject"
                onclick="alert('Fitur penolakan pembayaran akan dihubungkan ke database.')">
                Tolak
            </button>
        </div>

        <div class="guarantee">
            Garansi Hasil Segar & Pengerjaan Tepat Waktu atau Dana Kembali
        </div>
    </section>

</div>
</body>
</html>
