<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pelanggan - TAC Floristry</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #fff8f8;
            min-height: 100vh;
            padding: 30px 16px;
            color: #34292c;
        }
        .container { max-width: 650px; margin: auto; }
        .quote {
            background: linear-gradient(120deg, #df91a0, #a64f65);
            color: white;
            padding: 28px;
            border-radius: 24px;
            margin-bottom: 28px;
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-style: italic;
        }
        .card {
            background: white;
            padding: 40px;
            border-radius: 32px;
            box-shadow: 0 12px 40px #d58a9b44;
        }
        .brand {
            color: #d96f84;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 12px;
            font-size: 13px;
        }
        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            margin-bottom: 30px;
        }
        .form-group { margin-bottom: 22px; }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
        }
        input {
            width: 100%;
            padding: 15px 18px;
            border: 1px solid #e8dddd;
            background: #fdfafa;
            border-radius: 30px;
            font-size: 15px;
            outline: none;
            font-family: 'DM Sans', sans-serif;
        }
        input:focus {
            border-color: #d4778a;
            box-shadow: 0 0 0 3px #d4778a22;
        }
        .password-wrapper { position: relative; width: 100%; }
        .password-wrapper input { padding-right: 52px; }
        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #a99b9e;
            cursor: pointer;
            padding: 4px;
            display: flex;
            align-items: center;
        }
        .toggle-password svg { width: 20px; height: 20px; }
        .error { color: #d95368; font-size: 13px; margin-top: 6px; }
        .submit-button {
            width: 100%;
            padding: 17px;
            margin-top: 20px;
            background: #d4778a;
            border: none;
            border-radius: 30px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
        }
        .submit-button:hover { background: #bd6176; }
        .alert {
            padding: 12px 15px;
            border-radius: 16px;
            font-size: 13px;
            margin-bottom: 18px;
        }
        .alert-error { background: #fde8ec; color: #b4233c; }
        .alert-success { background: #e4f5e8; color: #26733b; }
        .footer { text-align: center; margin-top: 28px; font-size: 15px; }
        a { color: #d4778a; font-weight: 700; text-decoration: none; }
        @media(max-width: 500px) {
            .card { padding: 26px 20px; }
            h1 { font-size: 28px; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="quote">
        “Setiap kisah berharga bermula dari perhatian yang tulus.”
    </div>

    <div class="card">
        <div class="brand">TAC FLORISTRY REGISTRATION</div>
        <h1>Buat Akun Pelanggan</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('pelanggan.register.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nama">Nama Lengkap *</label>
                <input type="text" id="nama" name="nama"
                       placeholder="cth. Safira Andini"
                       value="{{ old('nama') }}" required>
                @error('nama') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email"
                       placeholder="nama@email.com"
                       value="{{ old('email') }}" required>
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor WhatsApp / HP *</label>
                <input type="text" id="no_hp" name="no_hp"
                       placeholder="0812xxxxxxxx"
                       value="{{ old('no_hp') }}" required>
                @error('no_hp') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Lengkap *</label>
                <input type="text" id="alamat" name="alamat"
                       placeholder="Jl. Mawar No. 12, Indramayu"
                       value="{{ old('alamat') }}" required>
                @error('alamat') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi *</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="password"
                           placeholder="Minimal 8 karakter" required>
                    <button type="button" class="toggle-password"
                            onclick="togglePassword('password')"
                            aria-label="Tampilkan kata sandi">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Kata Sandi *</label>
                <div class="password-wrapper">
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           placeholder="Ulangi kata sandi" required>
                    <button type="button" class="toggle-password"
                            onclick="togglePassword('password_confirmation')"
                            aria-label="Tampilkan kata sandi">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="submit-button">Daftar Akun Sekarang →</button>
        </form>
    </div>

    <div class="footer">
        Sudah punya akun TAC? <a href="{{ route('pelanggan.login') }}">Masuk ke Akun ↗</a>
    </div>
</div>

<script>
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
</body>
</html>
