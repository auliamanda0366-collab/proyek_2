@php
    $isAdmin = ($portal ?? 'user') === 'admin';
    $resetRoute = $isAdmin ? route('admin.password.reset') : route('pelanggan.password.reset');
    $resendRoute = $isAdmin ? route('admin.password.send') : route('pelanggan.password.send');
    $loginRoute = $isAdmin ? route('admin.login') : route('pelanggan.login');
    $accent = $isAdmin ? '#98465D' : '#d4778a';
    $accentHover = $isAdmin ? '#853B52' : '#bd6176';
    $bgColor = $isAdmin ? '#FFF7F7' : '#fff5f6';
    $inputRadius = $isAdmin ? '14px' : '25px';
    $devCode = session("otp_dev_code_{$portal}");
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Kode Gmail - TAC Floristry</title>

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
            padding: 36px 30px;
            width: 100%;
            max-width: 420px;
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
            margin-bottom: 20px;
        }
        .alert {
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 14px;
        }
        .alert-error { background: #fde8ec; color: #b4233c; }
        .alert-success { background: #e4f5e8; color: #26733b; }
        .alert-dev {
            background: #fff4e5;
            border: 1px dashed #e2a03f;
            color: #7c4d08;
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
            border-radius: {{ $inputRadius }};
            font-size: 14px;
            outline: none;
        }
        input:focus {
            border-color: {{ $accent }};
            box-shadow: 0 0 0 3px #98465D20;
        }
        .otp-input {
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 8px;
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
            margin-top: 4px;
            background: {{ $accent }};
            color: white;
            border: none;
            border-radius: {{ $inputRadius }};
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }
        .submit-btn:hover { background: {{ $accentHover }}; }
        .resend-form {
            margin-top: 14px;
            text-align: center;
        }
        .resend-btn {
            background: transparent;
            border: none;
            color: #98465D;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: underline;
        }
        .back-link {
            margin-top: 16px;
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
    <h2>{{ !empty($verifiedToken) ? 'Buat Kata Sandi Baru' : 'Masukkan Kode Gmail' }}</h2>
    <p class="subtitle">
        @if(!empty($verifiedToken))
            Tautan verifikasi untuk <strong>{{ $email }}</strong> valid. Silakan langsung masukkan kata sandi baru Anda.
        @else
            Kami telah mengirimkan kode 6 digit &amp; tautan reset ke <strong>{{ $email }}</strong>. Masukkan kode tersebut atau klik tautan dari Gmail untuk membuat kata sandi baru.
        @endif
    </p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if(!empty($tokenError))
        <div class="alert alert-error">{{ $tokenError }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    @if(!empty($devCode) && empty($verifiedToken))
        <div class="alert alert-dev">
            <strong>Mode Uji Lokal (MAIL_MAILER=log):</strong> Kode verifikasi Anda adalah <strong>{{ $devCode }}</strong>. (Atur Gmail SMTP di <code>.env</code> untuk mengirim ke inbox asli).
        </div>
    @endif

    <form action="{{ $resetRoute }}" method="POST">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">

        @if(!empty($verifiedToken))
            <input type="hidden" name="reset_token" value="{{ $verifiedToken }}">
        @else
            <label for="otp_code">Kode Verifikasi 6 Digit</label>
            <input type="text"
                   id="otp_code"
                   name="otp_code"
                   class="otp-input"
                   value="{{ old('otp_code') }}"
                   inputmode="numeric"
                   pattern="[0-9]{6}"
                   maxlength="6"
                   placeholder="••••••"
                   required autofocus>
        @endif

        <label for="password">Kata Sandi Baru</label>
        <div class="password-wrapper">
            <input type="password" id="password" name="password"
                   placeholder="Minimal 8 karakter" required>
            <button type="button"
                    class="toggle-password"
                    onclick="toggleField('password', 'eyeIcon1')"
                    aria-label="Tampilkan kata sandi baru">
                <svg id="eyeIcon1" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>

        <label for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
        <div class="password-wrapper">
            <input type="password" id="password_confirmation" name="password_confirmation"
                   placeholder="Ulangi kata sandi baru" required>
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

        <button type="submit" class="submit-btn">Simpan Kata Sandi Baru</button>
    </form>

    <form action="{{ $resendRoute }}" method="POST" class="resend-form">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">
        <button type="submit" class="resend-btn">Belum dapat email? Kirim ulang kode</button>
    </form>

    <div class="back-link">
        <a href="{{ $loginRoute }}">← Kembali ke Halaman Login</a>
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
