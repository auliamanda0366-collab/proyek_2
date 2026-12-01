<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Akun Pelanggan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff5f6;
            padding: 30px;
        }

        .card {
            max-width: 550px;
            margin: auto;
            padding: 35px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 25px #d4778a33;
        }

        input {
            width: 100%;
            padding: 13px;
            margin: 10px 0 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-sizing: border-box;
        }

        button {
            padding: 13px 25px;
            background: #d4778a;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
        }

        a { color: #c76d82; }
    </style>
</head>

<body>

<div class="card">

    <h2>Edit Akun Pelanggan</h2>

    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        <label>Nama Lengkap</label>
        <input type="text" name="name"
            value="{{ old('name', $user->name) }}" required>

        <label>Email</label>
        <input type="email" name="email"
            value="{{ old('email', $user->email) }}">

        <label>Nomor WhatsApp</label>
        <input type="text" name="phone"
            value="{{ old('phone', $user->phone) }}">

        <label>Password Baru (Opsional)</label>
        <input type="password" name="password"
            placeholder="Kosongkan jika tidak diubah">

        <button type="submit">Simpan Perubahan</button>

    </form>

    <br>
    <a href="{{ route('admin.users.index') }}">← Kembali</a>

</div>

</body>
</html>