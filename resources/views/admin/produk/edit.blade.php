<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Admin TAC Floristry</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#FFF7F7] p-5 text-[#30252A]">
<div class="mx-auto max-w-xl rounded-2xl border border-pink-100 bg-white p-6 shadow-sm">
    <h1 class="mb-4 text-xl font-bold text-[#98465D]">Edit Produk</h1>

    @if($errors->any())
        <ul class="mb-4 list-disc pl-5 text-sm text-red-600">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="mb-1 block text-sm font-semibold">Kategori</label>
            <select name="id_kategori" class="w-full rounded-xl border border-pink-200 p-3" required>
                @foreach($kategori as $kat)
                    <option value="{{ $kat->id_kategori }}"
                        {{ old('id_kategori', $produk->id_kategori) == $kat->id_kategori ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Nama Produk</label>
            <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}"
                   class="w-full rounded-xl border border-pink-200 p-3" required>
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Deskripsi</label>
            <textarea name="deskripsi_produk" rows="3"
                      class="w-full rounded-xl border border-pink-200 p-3">{{ old('deskripsi_produk', $produk->deskripsi_produk) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="mb-1 block text-sm font-semibold">Harga (Rp)</label>
                <input type="number" name="harga_produk" value="{{ old('harga_produk', $produk->harga_produk) }}" min="0"
                       class="w-full rounded-xl border border-pink-200 p-3" required>
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold">Stok</label>
                <input type="number" name="stok_produk" value="{{ old('stok_produk', $produk->stok_produk) }}" min="0"
                       class="w-full rounded-xl border border-pink-200 p-3" required>
            </div>
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Status</label>
            <select name="status_produk" class="w-full rounded-xl border border-pink-200 p-3" required>
                <option value="tersedia" {{ old('status_produk', $produk->status_produk) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="habis" {{ old('status_produk', $produk->status_produk) == 'habis' ? 'selected' : '' }}>Habis</option>
            </select>
        </div>

        <div>
            <label class="mb-1 block text-sm font-semibold">Gambar Baru (Opsional)</label>
            <input type="file" name="gambar" accept="image/*" class="w-full rounded-xl border border-pink-200 p-2">
        </div>

        <div class="flex gap-3 pt-2">
            <a href="{{ route('admin.produk.index') }}"
               class="rounded-xl bg-gray-100 px-5 py-3 text-sm font-semibold">Batal</a>
            <button type="submit"
                    class="flex-1 rounded-xl bg-[#98465D] py-3 text-sm font-semibold text-white">Simpan Perubahan</button>
        </div>
    </form>
</div>
</body>
</html>
