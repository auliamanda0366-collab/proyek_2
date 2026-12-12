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
        .password-wrapper {
            position: relative;
            margin-bottom: 16px;
        }
        .password-wrapper input {
            margin-bottom: 0;
            padding-right: 48px;
        }
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: auto;
            padding: 6px;
            background: transparent;
            color: #98717b;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .toggle-password:hover {
            background: #fceaec;
            color: #98465D;
        }
        .submit-btn {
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
        .submit-btn:hover { background: #bd6176; }
        .forgot-row {
            display: flex;
            justify-content: flex-end;
            margin: -8px 0 16px;
        }
        .forgot-link {
            color: #98465D;
            font-size: 12px;
            font-weight: 600;
        }
        .forgot-link:hover { text-decoration: underline; }
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 18px 0;
            color: #9d8b90;
            font-size: 12px;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #f0e1e5;
        }
        .google-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 16px;
            border-radius: 25px;
            border: 1.5px solid #e8dddd;
            background: #ffffff;
            color: #34292c;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .google-btn:hover {
            border-color: #d4778a;
            background: #fff9fa;
        }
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
        <div class="password-wrapper">
            <input type="password" id="password" name="password"
                   placeholder="Masukkan kata sandi" required>
            <button type="button"
                    class="toggle-password"
                    onclick="togglePassword()"
                    aria-label="Tampilkan kata sandi">
                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>

        <div class="forgot-row">
            <a href="{{ route('pelanggan.password.request') }}" class="forgot-link">Lupa kata sandi?</a>
        </div>

        <button type="submit" class="submit-btn">Masuk Sekarang</button>
    </form>

    <div class="divider">atau</div>

    <a href="{{ route('auth.google.redirect', ['portal' => 'user', 'intent' => 'login']) }}"
       class="google-btn">
        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.3-1.5 3.9-5.5 3.9-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.5 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.8 9.1-9.2 0-.6-.1-1.1-.2-1.6H12z"/>
            <path fill="#34A853" d="M3.6 7.4l3.2 2.4C7.7 7.9 9.7 6.5 12 6.5c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.5 14.6 2.5 12 2.5 8.3 2.5 5.1 4.6 3.6 7.4z"/>
            <path fill="#FBBC05" d="M12 21.5c2.5 0 4.7-.8 6.3-2.3l-2.9-2.4c-.8.6-1.9 1-3.4 1-2.6 0-4.9-1.8-5.7-4.2l-3.2 2.5c1.5 3.1 4.8 5.4 8.9 5.4z"/>
            <path fill="#4285F4" d="M21.1 12.3c0-.6-.1-1.2-.2-1.8H12v3.9h5.5c-.3 1.4-1.1 2.6-2.2 3.4l2.9 2.4c1.7-1.6 2.9-4 2.9-7.9z"/>
        </svg>
        <span>Masuk dengan Google</span>
    </a>

    <div class="links">
        <p>Belum punya akun? <a href="{{ route('pelanggan.register') }}">Daftar</a></p>
        <p><a href="{{ route('beranda') }}">← Kembali ke Beranda</a></p>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (input.type === 'password') {
            input.type = 'text';
            eyeIcon.innerHTML = `
                <path d="M3 3l18 18"/>
                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.8 15.8 0 0 1-4 4.8"/>
                <path d="M6.6 6.6C3.7 8.5 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 3.4-.6"/>
            `;
        } else {
            input.type = 'password';
            eyeIcon.innerHTML = `
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                <circle cx="12" cy="12" r="3"/>
            `;
        }
    }
</script>
</body>
</html>
