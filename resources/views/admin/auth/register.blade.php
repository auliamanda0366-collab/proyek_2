<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun Admin - TAC Floristry</title>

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
            padding: 24px 16px;
            color: #30252A;
        }
        .card {
            background: white;
            padding: 36px 30px;
            width: 100%;
            max-width: 440px;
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
            font-size: 27px;
            margin-bottom: 8px;
        }
        .subtitle {
            color: #88777C;
            font-size: 13px;
            line-height: 1.55;
            margin-bottom: 20px;
        }
        .alert {
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .alert-error { background: #fde8ec; color: #b4233c; }
        .alert-success { background: #e4f5e8; color: #26733b; }
        .google-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 16px;
            border-radius: 14px;
            border: 1.5px solid #ead8dc;
            background: #ffffff;
            color: #30252A;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .google-btn:hover {
            border-color: #98465D;
            background: #fff9fa;
        }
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
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            padding: 13px 16px;
            margin-bottom: 14px;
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
        .password-wrapper {
            position: relative;
            margin-bottom: 14px;
        }
        .password-wrapper input {
            margin-bottom: 0;
            padding-right: 46px;
        }
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: auto;
            padding: 6px;
            background: transparent;
            color: #88777C;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .toggle-password:hover {
            background: #FCEAEC;
            color: #98465D;
        }
        .submit-btn {
            width: 100%;
            padding: 14px;
            margin-top: 6px;
            background: #98465D;
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }
        .submit-btn:hover { background: #853B52; }
        .back-link {
            margin-top: 18px;
            text-align: center;
            font-size: 13px;
            line-height: 1.9;
        }
        .back-link a {
            color: #98465D;
            font-weight: 600;
            text-decoration: none;
        }
        @media (max-width: 460px) {
            .card { padding: 28px 20px; }
            h2 { font-size: 24px; }
        }
    </style>
</head>
<body>
<div class="card">
    <span class="badge">ADMIN PORTAL</span>
    <h2>Daftar Akun Admin</h2>
    <p class="subtitle">Buat akun khusus pengelola TAC Floristry (terpisah dari akun pelanggan).</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <a href="{{ route('auth.google.redirect', ['portal' => 'admin', 'intent' => 'register']) }}"
       class="google-btn">
        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.3-1.5 3.9-5.5 3.9-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.5 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.8 9.1-9.2 0-.6-.1-1.1-.2-1.6H12z"/>
            <path fill="#34A853" d="M3.6 7.4l3.2 2.4C7.7 7.9 9.7 6.5 12 6.5c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.5 14.6 2.5 12 2.5 8.3 2.5 5.1 4.6 3.6 7.4z"/>
            <path fill="#FBBC05" d="M12 21.5c2.5 0 4.7-.8 6.3-2.3l-2.9-2.4c-.8.6-1.9 1-3.4 1-2.6 0-4.9-1.8-5.7-4.2l-3.2 2.5c1.5 3.1 4.8 5.4 8.9 5.4z"/>
            <path fill="#4285F4" d="M21.1 12.3c0-.6-.1-1.2-.2-1.8H12v3.9h5.5c-.3 1.4-1.1 2.6-2.2 3.4l2.9 2.4c1.7-1.6 2.9-4 2.9-7.9z"/>
        </svg>
        <span>Daftar Admin dengan Google</span>
    </a>

    <div class="divider">atau daftar manual</div>

    <form action="{{ route('admin.register.store') }}" method="POST">
        @csrf

        <label for="name">Nama Lengkap *</label>
        <input type="text" id="name" name="name"
               value="{{ old('name') }}"
               placeholder="cth. Tia Aulia Cahyani" required>

        <label for="email">Email / Gmail Admin *</label>
        <input type="email" id="email" name="email"
               value="{{ old('email') }}"
               placeholder="admin@gmail.com" required>

        <label for="phone">Nomor WhatsApp (Opsional)</label>
        <input type="text" id="phone" name="phone"
               value="{{ old('phone') }}"
               placeholder="0896xxxxxxxx">

        <label for="password">Kata Sandi *</label>
        <div class="password-wrapper">
            <input type="password" id="password" name="password"
                   placeholder="Minimal 8 karakter" required>
            <button type="button"
                    class="toggle-password"
                    onclick="toggleField('password', 'eyeIcon1')"
                    aria-label="Tampilkan kata sandi">
                <svg id="eyeIcon1" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>

        <label for="password_confirmation">Konfirmasi Kata Sandi *</label>
        <div class="password-wrapper">
            <input type="password" id="password_confirmation" name="password_confirmation"
                   placeholder="Ulangi kata sandi" required>
            <button type="button"
                    class="toggle-password"
                    onclick="toggleField('password_confirmation', 'eyeIcon2')"
                    aria-label="Tampilkan konfirmasi kata sandi">
                <svg id="eyeIcon2" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>

        <button type="submit" class="submit-btn">Buat Akun Admin →</button>
    </form>

    <div class="back-link">
        <p>Sudah punya akun admin? <a href="{{ route('admin.login') }}">Login Admin</a></p>
        <p><a href="{{ route('beranda') }}">← Kembali ke Halaman Pelanggan</a></p>
    </div>
</div>

<script>
    function toggleField(inputId, iconId) {
        const input = document.getElementById(inputId);
        const eyeIcon = document.getElementById(iconId);
        if (!input || !eyeIcon) return;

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
