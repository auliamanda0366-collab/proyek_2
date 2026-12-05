<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Pelanggan - TAC Floristry</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #fff5f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            color: #34292c;
        }
        .card {
            background: white;
            padding: 40px 32px;
            width: 100%;
            max-width: 400px;
            border-radius: 28px;
            box-shadow: 0 12px 35px #d4778a33;
        }
        .brand {
            color: #d96f84;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }
        h2 {
            font-family: 'Playfair Display', serif;
            color: #98465D;
            font-size: 28px;
            margin-bottom: 20px;
        }
        .alert {
            padding: 12px 14px;
            border-radius: 14px;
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
            padding: 14px 16px;
            margin-bottom: 16px;
            border: 1px solid #e8dddd;
            background: #fdfafa;
            border-radius: 25px;
            font-size: 14px;
            outline: none;
        }
        input:focus {
            border-color: #d4778a;
            box-shadow: 0 0 0 3px #d4778a22;
        }
        button {
            width: 100%;
            padding: 14px;
            background: #d4778a;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover { background: #bd6176; }
        .links {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
            line-height: 1.8;
        }
        a {
            color: #c96f83;
            font-weight: 700;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="brand">TAC FLORISTRY</div>
    <h2>Masuk Pelanggan</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('pelanggan.login.store') }}" method="POST">
        @csrf

        <label for="email">Email</label>
        <input type="email" id="email" name="email"
               value="{{ old('email') }}"
               placeholder="nama@email.com" required>

        <label for="password">Kata Sandi</label>
        <input type="password" id="password" name="password"
               placeholder="Masukkan kata sandi" required>

        <button type="submit">Masuk Sekarang</button>
    </form>

    <div class="links">
        <p>Belum punya akun? <a href="{{ route('pelanggan.register') }}">Daftar</a></p>
        <p><a href="{{ route('beranda') }}">← Kembali ke Beranda</a></p>
    </div>
</div>
</body>
</html>
