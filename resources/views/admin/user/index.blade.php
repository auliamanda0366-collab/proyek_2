<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pelanggan - TAC Floristry</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff6f7;
            padding: 30px;
            color: #403236;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 25px #d4778a22;
        }

        h1 { color: #c76d82; }

        .search {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 20px;
            width: 250px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #f0dddd;
            text-align: left;
        }

        th {
            background: #f9e5e9;
            color: #a9576d;
        }

        .btn {
            padding: 8px 13px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .edit {
            background: #e6a0ae;
            color: white;
        }

        .delete {
            background: #dc6675;
            color: white;
        }

        .success {
            background: #e4f5e8;
            color: #26733b;
            padding: 12px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>TAC Floristry</h1>
    <h2>Manajemen Akun Pelanggan</h2>

    <p>
        Selamat datang, {{ auth()->user()->name }}!
        | <a href="{{ route('admin.dashboard') }}">← Dashboard Admin</a>
    </p>

    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <form action="{{ route('admin.users.index') }}" method="GET">
        <input type="text"
            name="search"
            class="search"
            placeholder="Cari nama/email/WhatsApp..."
            value="{{ request('search') }}">

        <button class="btn edit" type="submit">Cari</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Email</th>
                <th>WhatsApp</th>
                <th>Tanggal Daftar</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $loop->iteration + $users->firstItem() - 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email ?? '-' }}</td>
                    <td>{{ $user->phone ?? '-' }}</td>
                    <td>{{ $user->created_at->format('d-m-Y') }}</td>
                    <td>
                        <a href="{{ route('admin.users.edit', $user->id) }}"
                            class="btn edit">Edit</a>

                        <form action="{{ route('admin.users.destroy', $user->id) }}"
                            method="POST"
                            style="display:inline"
                            onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                            @csrf
                            @method('DELETE')

                            <button class="btn delete" type="submit">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center">
                        Belum ada pelanggan terdaftar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $users->links() }}

</div>

</body>
</html>