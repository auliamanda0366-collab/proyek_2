
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pesanan - TAC Floristry</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #fff8f8;
            color: #30272a;
        }

        .container {
            max-width: 850px;
            margin: auto;
            padding: 25px 22px 110px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 5px 30px;
        }

        .logo {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #fce9ed;
            color: #98485e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-weight: bold;
        }

        .profile {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #f4e5e7;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #786d70;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .search {
            width: 100%;
            padding: 16px 20px;
            border: none;
            border-radius: 35px;
            background: white;
            font-family: inherit;
            font-size: 15px;
            margin-bottom: 25px;
            box-shadow: 0 2px 12px rgba(100,60,70,.04);
        }

        .notice {
            background: #fff0f1;
            border-radius: 22px;
            padding: 20px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .notice strong {
            color: #98485e;
        }

        .order-card {
            background: white;
            border-radius: 25px;
            padding: 23px;
            margin-bottom: 22px;
            box-shadow: 0 4px 18px rgba(100,60,70,.04);
        }

        .order-top {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .order-code {
            color: #98485e;
            font-weight: 700;
            font-size: 16px;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 25px;
            font-size: 12px;
            margin-top: 8px;
            background: #f9dce2;
            color: #98485e;
        }

        .status.done {
            background: #d9ead7;
            color: #52704f;
        }

        .price {
            font-size: 22px;
            font-weight: 700;
            text-align: right;
        }

        .payment-status {
            display: inline-block;
            background: #d9ead7;
            color: #52704f;
            border-radius: 20px;
            padding: 6px 10px;
            font-size: 12px;
            margin-top: 7px;
        }

        .customer {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #fff0f2;
            border-radius: 30px;
            padding: 13px 17px;
            margin-bottom: 20px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #f5d5dc;
            color: #98485e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .customer small {
            display: block;
            color: #786d70;
            margin-top: 3px;
        }

        .product {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .product-image {
            width: 90px;
            height: 90px;
            border-radius: 20px;
            background: #f9e8eb;
            object-fit: cover;
        }

        .product-info h3 {
            font-size: 16px;
            margin-bottom: 6px;
        }

        .product-info p {
            font-size: 13px;
            color: #786d70;
            line-height: 1.6;
        }

        .card-message {
            background: #fff4f4;
            border-radius: 22px;
            padding: 16px;
            margin-bottom: 20px;
            color: #786d70;
            font-size: 13px;
            line-height: 1.6;
        }

        .card-message em {
            display: block;
            color: #30272a;
            margin-top: 8px;
            font-family: 'Playfair Display', serif;
            font-size: 15px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            text-align: center;
            padding: 14px 18px;
            border-radius: 30px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            flex: 1;
        }

        .btn-detail {
            background: #f5e6e8;
            color: #68434e;
        }

        .btn-verify {
            background: #98485e;
            color: white;
        }

        .empty {
            text-align: center;
            background: white;
            padding: 35px;
            border-radius: 22px;
            color: #786d70;
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 250, 250, .97);
            border-top: 1px solid #f1e4e6;
            display: flex;
            justify-content: center;
            gap: 35px;
            padding: 15px;
        }

        .bottom-nav a {
            color: #786d70;
            text-decoration: none;
            font-size: 13px;
            text-align: center;
        }

        .bottom-nav a.active {
            color: #98485e;
            font-weight: bold;
        }

        @media(max-width: 550px) {
            .container {
                padding: 15px 14px 100px;
            }

            h1 {
                font-size: 29px;
            }

            .order-card {
                padding: 18px;
            }

            .price {
                font-size: 19px;
            }

            .product-image {
                width: 75px;
                height: 75px;
            }

            .bottom-nav {
                gap: 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header class="header">
        <div class="logo">TAC</div>
        <div class="profile"></div>
    </header>

    <h1>Manajemen Pesanan Buket</h1>

    <p class="subtitle">
        Kelola dan perbarui status pesanan pelanggan secara realtime.
    </p>

    <input
        type="text"
        class="search"
        id="searchOrder"
        placeholder="Cari no. pesanan, nama pemesan, penerima..."
    >

    <div class="notice">
        ✨ <strong>Pesanan Pelanggan</strong><br>
        Kelola pesanan, periksa pembayaran, dan pastikan setiap buket
        sampai kepada pelanggan dengan baik!
    </div>

    @forelse($pesanans as $pesanan)

        <div class="order-card">

            <div class="order-top">

                <div>
                    <div class="order-code">
                        #{{ $pesanan['kode'] }}
                    </div>

                    <span class="status
                        {{ $pesanan['status'] == 'Selesai' ? 'done' : '' }}">
                        {{ $pesanan['status'] }}
                    </span>
                </div>

                <div>
                    <div class="price">
                        Rp {{ number_format($pesanan['harga'], 0, ',', '.') }}
                    </div>

                    <span class="payment-status">
                        ✓ {{ $pesanan['status_pembayaran'] }}
                    </span>
                </div>

            </div>

            <div class="customer">
                <div class="avatar">
                    {{ strtoupper(substr($pesanan['pelanggan'], 0, 1)) }}
                </div>

                <div>
                    <strong>{{ $pesanan['pelanggan'] }}</strong>
                    <small>{{ $pesanan['telepon'] }}</small>
                </div>
            </div>

            <div class="product">

                @if(!empty($pesanan['gambar']))
                    <img
                        class="product-image"
                        src="{{ asset($pesanan['gambar']) }}"
                        alt="{{ $pesanan['produk'] }}"
                        onerror="this.style.display='none'"
                    >
                @endif

                <div class="product-info">
                    <h3>{{ $pesanan['produk'] }}</h3>
                    <p>{{ $pesanan['deskripsi'] }}</p>
                </div>

            </div>

            @if(!empty($pesanan['kartu']))
                <div class="card-message">
                    ✉ {{ $pesanan['jenis_kartu'] }}
                    <em>“{{ $pesanan['kartu'] }}”</em>
                </div>
            @endif

            <div class="actions">

                <a
                    href="{{ route('admin.pesanan.verifikasi', $pesanan['kode']) }}"
                    class="btn btn-detail"
                >
                    Detail Pesanan
                </a>

                <a
                    href="{{ route('admin.pesanan.verifikasi', $pesanan['kode']) }}"
                    class="btn btn-verify"
                >
                    {{ $pesanan['status_pembayaran'] == 'Menunggu verifikasi'
                        ? 'Konfirmasi Pembayaran'
                        : 'Lihat Verifikasi' }}
                </a>

            </div>

        </div>

    @empty

        <div class="empty">
            Belum ada pesanan pelanggan.
        </div>

    @endforelse

</div>

<nav class="bottom-nav">
    <a href="{{ route('admin.dashboard') }}">⌂<br>Beranda</a>
    <a href="#">♧<br>Produk</a>
    <a href="{{ route('admin.users.index') }}">♙<br>Pelanggan</a>
    <a href="{{ route('admin.pesanan.index') }}" class="active">▣<br>Pesanan</a>
</nav>

<script>
    const searchInput = document.getElementById('searchOrder');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();

        document.querySelectorAll('.order-card').forEach(card => {
            card.style.display = card.innerText.toLowerCase().includes(keyword)
                ? ''
                : 'none';
        });
    });
</script>

</body>
</html>
