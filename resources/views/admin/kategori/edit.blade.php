<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Admin TAC Floristry</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#FFF7F7] p-5 text-[#30252A]">
<div class="mx-auto max-w-xl rounded-2xl border border-pink-100 bg-white p-6 shadow-sm">
    <h1 class="mb-4 text-xl font-bold text-[#98465D]">Edit Kategori</h1>

    @if($errors->any())
        <ul class="mb-4 list-disc pl-5 text-sm text-red-600">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.kategori.update', $kategori->id_kategori) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="mb-1 block text-sm font-semibold">Nama Kategori</label>
            <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                   class="w-full rounded-xl border border-pink-200 p-3" required>
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Deskripsi</label>
            <textarea name="deskripsi_kategori" rows="3"
                      class="w-full rounded-xl border border-pink-200 p-3">{{ old('deskripsi_kategori', $kategori->deskripsi_kategori) }}</textarea>
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Gambar Baru (Opsional)</label>
            <input type="file" name="gambar" accept="image/*" class="w-full rounded-xl border border-pink-200 p-2">
        </div>

        <div class="flex gap-3 pt-2">
            <a href="{{ route('admin.kategori.index') }}"
               class="rounded-xl bg-gray-100 px-5 py-3 text-sm font-semibold">Batal</a>
            <button type="submit"
                    class="flex-1 rounded-xl bg-[#98465D] py-3 text-sm font-semibold text-white">Simpan Perubahan</button>
        </div>
    </form>
</div>
</body>
</html>
