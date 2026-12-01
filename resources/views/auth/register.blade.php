
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi - TAC Floristry</title>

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
            min-height: 100vh;
            padding: 30px 16px;
            color: #34292c;
        }

        .container {
            max-width: 650px;
            margin: auto;
        }

        .quote {
            background: linear-gradient(120deg, #df91a0, #a64f65);
            color: white;
            padding: 30px;
            border-radius: 24px;
            margin-bottom: 30px;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-style: italic;
        }

        .card {
            background: white;
            padding: 45px;
            border-radius: 35px;
            box-shadow: 0 12px 40px #d58a9b55;
        }

        .brand {
            color: #d96f84;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            margin-bottom: 40px;
        }

        .form-group {
            margin-bottom: 27px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 12px;
        }

        input {
            width: 100%;
            padding: 18px;
            border: 1px solid #e8dddd;
            background: #fdfafa;
            border-radius: 35px;
            font-size: 16px;
            outline: none;
            font-family: 'DM Sans', sans-serif;
        }

        input:focus {
            border-color: #d4778a;
            box-shadow: 0 0 0 3px #d4778a22;
        }

        /* Container password dan tombol mata */
        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper input {
            padding-right: 55px;
        }

        /* Tombol ikon mata */
        .toggle-password {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            width: auto;
            padding: 5px;
            margin: 0;
            color: #a99b9e;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-password:hover {
            background: transparent;
            color: #d4778a;
        }

        .toggle-password svg {
            width: 22px;
            height: 22px;
        }

        .error {
            color: #d95368;
            font-size: 13px;
            margin-top: 7px;
        }

        /* Tombol daftar */
        .submit-button {
            width: 100%;
            padding: 19px;
            margin-top: 35px;
            background: #d4778a;
            border: none;
            border-radius: 35px;
            color: white;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
        }

        .submit-button:hover {
            background: #bd6176;
        }

        .footer {
            text-align: center;
            margin-top: 35px;
        }

        a {
            color: #d4778a;
            font-weight: 700;
            text-decoration: none;
        }

        @media(max-width: 500px) {
            .card {
                padding: 28px 20px;
            }

            h1 {
                font-size: 30px;
            }

            .quote {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="quote">
        “Setiap kisah berharga bermula dari
        perhatian yang tulus.”
    </div>

    <div class="card">

        <div class="brand">
            &lt;/&gt; TAC FLORISTRY REGISTRATION
        </div>

        <h1>Buat Akun Baru</h1>

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <!-- Nama Lengkap -->
            <div class="form-group">
                <label>Nama Lengkap *</label>

                <input type="text"
                    name="name"
                    placeholder="cth. Safira Andini"
                    value="{{ old('name') }}"
                    required>

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email atau WhatsApp -->
            <div class="form-group">
                <label>Email atau Nomor WhatsApp *</label>

                <input type="text"
                    name="contact"
                    placeholder="nama@email.com atau 0812xxxxxxxx"
                    value="{{ old('contact') }}"
                    required>

                @error('contact')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Kata Sandi -->
            <div class="form-group">
                <label for="password">Kata Sandi *</label>

                <div class="password-wrapper">

                    <input type="password"
                        name="password"
                        id="password"
                        placeholder="Buat kata sandi yang kuat"
                        required>

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('password', this)"
                        aria-label="Tampilkan kata sandi">

                        <!-- Ikon mata -->
                        <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>

                    </button>
                </div>

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Konfirmasi Kata Sandi -->
            <div class="form-group">
                <label for="password_confirmation">
                    Konfirmasi Kata Sandi *
                </label>

                <div class="password-wrapper">

                    <input type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        placeholder="Ulangi kata sandi"
                        required>

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('password_confirmation', this)"
                        aria-label="Tampilkan kata sandi">

                        <!-- Ikon mata -->
                        <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>

                    </button>
                </div>
            </div>

            <!-- Tombol Daftar -->
            <button type="submit" class="submit-button">
                Daftar Akun Sekarang →
            </button>

        </form>

    </div>

    <!-- Footer -->
    <div class="footer">
        Sudah punya akun TAC?
        <a href="{{ route('login') }}">Masuk ke Akun ↗</a>
    </div>

</div>

<!-- JavaScript Toggle Password -->
<script>
    function togglePassword(inputId, button) {

        const input = document.getElementById(inputId);

        if (input.type === "password") {

            // Menampilkan password
            input.type = "text";

            button.innerHTML = `
                <svg viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5
                        c6.5 0 10 7 10 7a14 14 0 0 1-3 3.8"/>
                    <path d="M6.2 6.2C3.5 8 2 12 2 12
                        s3.5 7 10 7a10 10 0 0 0 4-.8"/>
                </svg>
            `;

            button.setAttribute(
                "aria-label",
                "Sembunyikan kata sandi"
            );

        } else {

            // Menyembunyikan password
            input.type = "password";

            button.innerHTML = `
                <svg viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="M2 12s3.5-7 10-7 10 7 10 7
                        -3.5 7-10 7-10-7-10-7z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            `;

            button.setAttribute(
                "aria-label",
                "Tampilkan kata sandi"
            );
        }
    }
</script>

</body>
</html>
