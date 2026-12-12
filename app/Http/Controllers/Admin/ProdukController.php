<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use App\Support\ProdukVarianHarga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with('kategori')->latest('id_produk')->get();
        $kategori = Kategori::withCount('produk')->get();

        $allPrices = ProdukVarianHarga::loadAll();
        $varianHargaMap = [];
        foreach ($produk as $item) {
            $varianHargaMap[$item->id_produk] = ProdukVarianHarga::getForProduk($item, $allPrices);
        }

        return view('admin.produk.index', compact('produk', 'kategori', 'varianHargaMap'));
    }

    public function create()
    {
        $kategori = Kategori::all();

        return view('admin.produk.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'nama_produk' => 'required|string|max:255',
            'deskripsi_produk' => 'nullable|string',
            'harga_small' => 'required|numeric|min:0',
            'harga_medium' => 'required|numeric|min:0',
            'harga_large' => 'required|numeric|min:0',
            'status_produk' => 'required|in:tersedia,habis',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'harga_small.required' => 'Harga ukuran Small wajib diisi.',
            'harga_medium.required' => 'Harga ukuran Medium wajib diisi.',
            'harga_large.required' => 'Harga ukuran Large wajib diisi.',
        ]);

        $hargaSmall = (int) $validated['harga_small'];
        $hargaMedium = (int) $validated['harga_medium'];
        $hargaLarge = (int) $validated['harga_large'];

        $data = [
            'id_kategori' => $validated['id_kategori'],
            'nama_produk' => $validated['nama_produk'],
            'deskripsi_produk' => $validated['deskripsi_produk'] ?? null,
            'harga_produk' => min($hargaSmall, $hargaMedium, $hargaLarge),
            'stok_produk' => 1,
            'status_produk' => $validated['status_produk'],
        ];

        if (Schema::hasColumns('produk', ['harga_small', 'harga_medium', 'harga_large'])) {
            $data['harga_small'] = $hargaSmall;
            $data['harga_medium'] = $hargaMedium;
            $data['harga_large'] = $hargaLarge;
        }

        if ($request->hasFile('gambar')) {
            $data['gambar'] = 'storage/' . $request->file('gambar')->store('produk', 'public');
        }

        $produk = Produk::create($data);
        ProdukVarianHarga::save((int) $produk->id_produk, $hargaSmall, $hargaMedium, $hargaLarge);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $kategori = Kategori::all();
        $hargaUkuran = ProdukVarianHarga::getForProduk($produk);

        return view('admin.produk.edit', compact('produk', 'kategori', 'hargaUkuran'));
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'nama_produk' => 'required|string|max:255',
            'deskripsi_produk' => 'nullable|string',
            'harga_small' => 'required|numeric|min:0',
            'harga_medium' => 'required|numeric|min:0',
            'harga_large' => 'required|numeric|min:0',
            'status_produk' => 'required|in:tersedia,habis',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'harga_small.required' => 'Harga ukuran Small wajib diisi.',
            'harga_medium.required' => 'Harga ukuran Medium wajib diisi.',
            'harga_large.required' => 'Harga ukuran Large wajib diisi.',
        ]);

        $hargaSmall = (int) $validated['harga_small'];
        $hargaMedium = (int) $validated['harga_medium'];
        $hargaLarge = (int) $validated['harga_large'];

        $data = [
            'id_kategori' => $validated['id_kategori'],
            'nama_produk' => $validated['nama_produk'],
            'deskripsi_produk' => $validated['deskripsi_produk'] ?? null,
            'harga_produk' => min($hargaSmall, $hargaMedium, $hargaLarge),
            'status_produk' => $validated['status_produk'],
        ];

        if (Schema::hasColumns('produk', ['harga_small', 'harga_medium', 'harga_large'])) {
            $data['harga_small'] = $hargaSmall;
            $data['harga_medium'] = $hargaMedium;
            $data['harga_large'] = $hargaLarge;
        }

        if ($request->hasFile('gambar')) {
            $data['gambar'] = 'storage/' . $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);
        ProdukVarianHarga::save((int) $produk->id_produk, $hargaSmall, $hargaMedium, $hargaLarge);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    public function toggleStatus(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $produk->status_produk = $produk->status_produk === 'tersedia' ? 'habis' : 'tersedia';
        $produk->save();

        if ($request->expectsJson()) {
            return response()->json([
                'status_produk' => $produk->status_produk,
            ]);
        }

        $message = $produk->status_produk === 'tersedia'
            ? 'Produk ditampilkan dan bisa dipesan pelanggan.'
            : 'Produk disembunyikan dari katalog pelanggan.';

        return redirect()->route('admin.produk.index')
            ->with('success', $message);
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $idProduk = (int) $produk->id_produk;
        $produk->delete();
        ProdukVarianHarga::delete($idProduk);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
