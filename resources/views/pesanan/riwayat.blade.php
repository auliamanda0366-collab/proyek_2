<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan | TAC Floristry</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pesanan.css') }}">
</head>
<body>
<div class="container">
    @include('components.header', ['showCart' => true])

    <section class="cart-heading">
        <h1>Riwayat Pesanan</h1>
        <p>Pantau status pesananmu di TAC Floristry 🌸</p>
    </section>

    <main class="pesanan-content">
        @if(session('success'))
            <p style="background:#e4f5e8;color:#26733b;padding:12px 16px;border-radius:12px;margin-bottom:16px;">
                {{ session('success') }}
            </p>
        @endif

        @forelse($pesanans as $pesanan)
            <div class="cart-item" style="display:block;padding:18px;margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                    <strong>Pesanan #{{ $pesanan->id_pesanan }}</strong>
                    <span style="background:#f9e5e9;color:#98465D;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:600;">
                        {{ ucwords(str_replace('_', ' ', $pesanan->status_pesanan ?? 'menunggu_konfirmasi')) }}
                    </span>
                </div>
                <p style="font-size:14px;color:#666;">Jumlah Item: {{ $pesanan->jumlah_pesanan }}</p>
                @if($pesanan->catatan_custom)
                    <p style="font-size:14px;color:#666;margin-top:4px;">Catatan: {{ $pesanan->catatan_custom }}</p>
                @endif
                <small style="color:#999;">{{ $pesanan->created_at?->format('d M Y, H:i') }}</small>
            </div>
        @empty
            <div class="empty-cart">
                <i class="fa-solid fa-receipt"></i>
                <h3>Belum ada riwayat pesanan</h3>
                <p>Yuk, mulai pesan buket favoritmu!</p>
                <a href="{{ route('produk.index') }}">Lihat Katalog</a>
            </div>
        @endforelse
    </main>

    @include('components.bottom-nav')
</div>
</body>
</html>
