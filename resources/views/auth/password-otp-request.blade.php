@php
    $isAdmin = ($portal ?? 'user') === 'admin';
    $sendRoute = $isAdmin ? route('admin.password.send') : route('pelanggan.password.send');
    $loginRoute = $isAdmin ? route('admin.login') : route('pelanggan.login');
    $accent = $isAdmin ? '#98465D' : '#d4778a';
    $accentHover = $isAdmin ? '#853B52' : '#bd6176';
    $bgColor = $isAdmin ? '#FFF7F7' : '#fff5f6';
    $inputRadius = $isAdmin ? '14px' : '25px';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Kata Sandi {{ $isAdmin ? 'Admin' : 'Pelanggan' }} - TAC Floristry</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: {{ $isAdmin ? "'Plus Jakarta Sans'" : "'DM Sans'" }}, sans-serif;
            background: {{ $bgColor }};
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            color: #30252A;
        }
        .card {
            background: white;
            padding: 38px 30px;
            width: 100%;
            max-width: 410px;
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
            font-size: 26px;
            margin-bottom: 8px;
        }
        .subtitle {
            color: #88777C;
            font-size: 13px;
            line-height: 1.6;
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
            border-radius: {{ $inputRadius }};
            font-size: 14px;
            outline: none;
        }
        input:focus {
            border-color: {{ $accent }};
            box-shadow: 0 0 0 3px #98465D20;
        }
        .submit-btn {
            width: 100%;
            padding: 14px;
            background: {{ $accent }};
            color: white;
            border: none;
            border-radius: {{ $inputRadius }};
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }
        .submit-btn:hover { background: {{ $accentHover }}; }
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
        @media (max-width: 460px) {
            .card { padding: 28px 20px; }
        }
    </style>
</head>
<body>
<div class="card">
    <span class="badge">{{ $isAdmin ? 'ADMIN PORTAL' : 'TAC FLORISTRY' }}</span>
    <h2>Lupa Kata Sandi</h2>
    <p class="subtitle">
        Masukkan alamat Gmail yang terdaftar di akun {{ $isAdmin ? 'Admin' : 'Pelanggan' }} Anda. Kami akan mengirimkan kode verifikasi 6 digit ke Gmail tersebut.
    </p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form action="{{ $sendRoute }}" method="POST">
        @csrf

        <label for="email">Alamat Email / Gmail Terdaftar</label>
        <input type="email" id="email" name="email"
               value="{{ old('email') }}"
               placeholder="nama@gmail.com" required autofocus>

        <button type="submit" class="submit-btn">Kirim Kode ke Gmail →</button>
    </form>

    <div class="back-link">
        <a href="{{ $loginRoute }}">← Kembali ke Halaman Login</a>
    </div>
</div>
</body>
</html>
