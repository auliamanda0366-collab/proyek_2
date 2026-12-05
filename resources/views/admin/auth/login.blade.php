<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - TAC Floristry</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #FFF7F7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            color: #30252A;
        }
        .card {
            background: white;
            padding: 40px 32px;
            width: 100%;
            max-width: 400px;
            border-radius: 28px;
            box-shadow: 0 12px 35px #98465D22;
            border: 1px solid #F7E1E6;
        }
        .badge {
            display: inline-block;
            background: #FCEAEC;
            color: #98465D;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 6px 12px;
            border-radius: 999px;
            margin-bottom: 14px;
        }
        h2 {
            font-family: 'Playfair Display', serif;
            color: #30252A;
            font-size: 28px;
            margin-bottom: 8px;
        }
        .subtitle {
            color: #88777C;
            font-size: 13px;
            margin-bottom: 22px;
        }
        .alert {
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .alert-error { background: #fde8ec; color: #b4233c; }
        .alert-success { background: #e4f5e8; color: #26733b; }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            padding: 13px 16px;
            margin-bottom: 16px;
            border: 1px solid #ead8dc;
            background: #fdfafa;
            border-radius: 14px;
            font-size: 14px;
            outline: none;
        }
        input:focus {
            border-color: #98465D;
            box-shadow: 0 0 0 3px #98465D20;
        }
        button {
            width: 100%;
            padding: 14px;
            background: #98465D;
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover { background: #853B52; }
        .back-link {
            margin-top: 18px;
            text-align: center;
            font-size: 13px;
        }
        .back-link a {
            color: #98465D;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="card">
    <span class="badge">ADMIN PORTAL</span>
    <h2>Login Admin TAC</h2>
    <p class="subtitle">Masuk untuk mengelola toko, produk, pelanggan, dan pesanan.</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('admin.login.store') }}" method="POST">
        @csrf

        <label for="contact">Email atau Nomor WhatsApp</label>
        <input type="text" id="contact" name="contact"
               value="{{ old('contact') }}"
               placeholder="admin@tacfloristry.com" required>

        <label for="password">Kata Sandi</label>
        <input type="password" id="password" name="password"
               placeholder="Masukkan kata sandi" required>

        <button type="submit">Masuk Dashboard Admin</button>
    </form>

    <div class="back-link">
        <a href="{{ route('beranda') }}">← Kembali ke Halaman Pelanggan</a>
    </div>
</div>
</body>
</html>
