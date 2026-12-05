<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login TAC Floristry</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff5f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: white;
            padding: 40px;
            width: 350px;
            border-radius: 25px;
            box-shadow: 0 10px 30px #d4778a44;
        }

        h2 {
            color: #c96f83;
        }

        input {
            width: 100%;
            padding: 14px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 25px;
            box-sizing: border-box;
        }

        /* PASSWORD */
        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper input {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 5px;
            width: auto;
            color: #98717b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background: #d4778a;
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #c96f83;
        }
    </style>
</head>

<body>
<div class="card">

    <h2>Masuk ke Akun TAC</h2>

    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <input
            type="text"
            name="contact"
            placeholder="Email atau Nomor WhatsApp"
            value="{{ old('contact') }}"
            required
        >

        <!-- INPUT PASSWORD -->
        <div class="password-wrapper">

            <input
                type="password"
                name="password"
                id="password"
                placeholder="Kata Sandi"
                required
            >

            <!-- IKON MATA -->
            <button
                type="button"
                class="toggle-password"
                onclick="togglePassword()"
                aria-label="Tampilkan kata sandi"
            >
                <svg
                    id="eyeIcon"
                    xmlns="http://www.w3.org/2000/svg"
                    width="21"
                    height="21"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </button>

        </div>

        <button type="submit" class="submit-btn">
            Masuk Sekarang
        </button>
    </form>

    <p>Belum punya akun?
        <a href="{{ route('register') }}">Daftar</a>
    </p>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';

            // Ikon mata dicoret
            eyeIcon.innerHTML = `
                <path d="M3 3l18 18"/>
                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.8 15.8 0 0 1-4 4.8"/>
                <path d="M6.6 6.6C3.7 8.5 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 3.4-.6"/>
            `;

        } else {
            password.type = 'password';

            // Ikon mata normal
            eyeIcon.innerHTML = `
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                <circle cx="12" cy="12" r="3"/>
            `;
        }
    }
</script>

</body>
</html>
