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

        h2 { color: #c96f83; }

        input {
            width: 100%;
            padding: 14px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 25px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 15px;
            background: #d4778a;
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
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

        <input type="text" name="contact"
            placeholder="Email atau Nomor WhatsApp" required>

        <input type="password" name="password"
            placeholder="Kata Sandi" required>

        <button type="submit">Masuk Sekarang</button>
    </form>

    <p>Belum punya akun?
        <a href="{{ route('register') }}">Daftar</a>
    </p>

</div>
</body>
</html>