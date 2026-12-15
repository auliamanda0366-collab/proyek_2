<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Support\CustomBuketConfig;
use App\Support\ProdukVarianHarga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomController extends Controller
{
    public function index()
    {
        $config = CustomBuketConfig::load();
        $produkList = Produk::with('kategori')->latest('id_produk')->get();
        $allPrices = ProdukVarianHarga::loadAll();
        $varianHargaMap = [];
        foreach ($produkList as $item) {
            $varianHargaMap[$item->id_produk] = ProdukVarianHarga::getForProduk($item, $allPrices);
        }

        return view('admin.custom.index', compact('config', 'produkList', 'varianHargaMap'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'config_json' => 'required|string',
        ]);

        $incoming = json_decode($request->input('config_json'), true);

        if (!is_array($incoming)) {
            return back()->with('error', 'Format data pengaturan custom tidak valid.');
        }

        $current = CustomBuketConfig::load();

        $categories = collect($incoming['categories'] ?? [])
            ->filter(fn ($item) => !empty(trim((string) ($item['name'] ?? ''))))
            ->map(fn ($item) => [
                'name' => trim((string) $item['name']),
                'description' => trim((string) ($item['description'] ?? '')),
                'icon' => trim((string) ($item['icon'] ?? 'fa-fan')) ?: 'fa-fan',
                'active' => (bool) ($item['active'] ?? true),
            ])
            ->values()
            ->all();

        $sizes = collect($incoming['sizes'] ?? [])
            ->filter(fn ($item) => !empty(trim((string) ($item['name'] ?? ''))))
            ->map(function ($item) {
                $name = trim((string) $item['name']);

                return [
                    'name' => $name,
                    'description' => trim((string) ($item['description'] ?? '')),
                    'favorite' => (bool) ($item['favorite'] ?? false),
                    'active' => (bool) ($item['active'] ?? true),
                    'is_custom' => (bool) ($item['is_custom'] ?? str_contains(strtolower($name), 'custom')),
                ];
            })
            ->values()
            ->all();

        $colors = collect($incoming['colors'] ?? [])
            ->filter(fn ($item) => !empty(trim((string) ($item['name'] ?? ''))))
            ->map(function ($item) {
                $name = trim((string) $item['name']);
                $hex = trim((string) ($item['hex'] ?? '#d998a7'));
                if (!preg_match('/^#[0-9a-fA-F]{6}$/', $hex)) {
                    $hex = '#d998a7';
                }

                return [
                    'name' => $name,
                    'label' => trim((string) ($item['label'] ?? '')) ?: $name,
                    'hex' => $hex,
                    'active' => (bool) ($item['active'] ?? true),
                ];
            })
            ->values()
            ->all();

        $wrappings = collect($incoming['wrappings'] ?? [])
            ->filter(fn ($item) => !empty(trim((string) ($item['name'] ?? ''))))
            ->map(fn ($item) => [
                'name' => trim((string) $item['name']),
                'active' => (bool) ($item['active'] ?? true),
            ])
            ->values()
            ->all();

        $ribbons = collect($incoming['ribbons'] ?? [])
            ->filter(fn ($item) => !empty(trim((string) ($item['name'] ?? ''))))
            ->map(fn ($item) => [
                'name' => trim((string) $item['name']),
                'active' => (bool) ($item['active'] ?? true),
            ])
            ->values()
            ->all();

        $budgets = collect($incoming['budgets'] ?? [])
            ->filter(fn ($item) => (int) ($item['max'] ?? 0) > 0)
            ->map(function ($item) {
                $min = max(0, (int) ($item['min'] ?? 0));
                $max = max($min, (int) ($item['max'] ?? 0));
                $label = trim((string) ($item['label'] ?? ''));

                if ($label === '') {
                    $label = 'Rp ' . round($min / 1000) . 'k - ' . round($max / 1000) . 'k';
                }

                return [
                    'label' => $label,
                    'min' => $min,
                    'max' => $max,
                    'active' => (bool) ($item['active'] ?? true),
                ];
            })
            ->values()
            ->all();

        $themes = collect($incoming['themes'] ?? [])
            ->filter(fn ($item) => !empty(trim((string) ($item['name'] ?? ''))))
            ->map(fn ($item) => [
                'name' => trim((string) $item['name']),
                'emoji' => trim((string) ($item['emoji'] ?? '✨')) ?: '✨',
                'active' => (bool) ($item['active'] ?? true),
            ])
            ->values()
            ->all();

        $updated = [
            'categories' => !empty($categories) ? $categories : $current['categories'],
            'sizes' => !empty($sizes) ? $sizes : $current['sizes'],
            'colors' => !empty($colors) ? $colors : $current['colors'],
            'wrappings' => !empty($wrappings) ? $wrappings : $current['wrappings'],
            'ribbons' => !empty($ribbons) ? $ribbons : $current['ribbons'],
            'budgets' => !empty($budgets) ? $budgets : $current['budgets'],
            'themes' => !empty($themes) ? $themes : $current['themes'],
            'inspirations' => $current['inspirations'] ?? [],
        ];

        CustomBuketConfig::save($updated);

        return redirect()->route('admin.custom.index')
            ->with('success', 'Pengaturan Custom Buket berhasil disimpan & dipublikasikan ke pelanggan!');
    }

    public function storeInspiration(Request $request)
    {
        $validated = $request->validate([
            'id_produk' => 'required|exists:produk,id_produk',
        ], [
            'id_produk.required' => 'Pilih produk terlebih dahulu.',
            'id_produk.exists' => 'Produk yang dipilih tidak ditemukan.',
        ]);

        $produk = Produk::findOrFail((int) $validated['id_produk']);
        $varianHarga = ProdukVarianHarga::getForProduk($produk);
        $hargaMin = ProdukVarianHarga::minPrice($varianHarga);

        $config = CustomBuketConfig::load();
        $inspirations = $config['inspirations'] ?? [];

        $inspId = 'prod-' . $produk->id_produk;
        $alreadyExists = collect($inspirations)->contains(function ($item) use ($produk, $inspId) {
            return (string) ($item['id'] ?? '') === $inspId
                || (int) ($item['product_id'] ?? 0) === (int) $produk->id_produk;
        });

        if ($alreadyExists) {
            return redirect()->route('admin.custom.index')
                ->with('success', 'Produk "' . $produk->nama_produk . '" sudah ada di Galeri Inspirasi.');
        }

        $inspirations[] = [
            'id' => $inspId,
            'product_id' => (int) $produk->id_produk,
            'title' => $produk->nama_produk,
            'price' => $hargaMin > 0 ? $hargaMin : (int) $produk->harga_produk,
            'description' => trim((string) ($produk->deskripsi_produk ?? '')),
            'image' => $produk->gambar ?: 'images/bunga-1.jpg',
            'active' => true,
        ];

        $config['inspirations'] = $inspirations;
        CustomBuketConfig::save($config);

        return redirect()->route('admin.custom.index')
            ->with('success', 'Produk "' . $produk->nama_produk . '" berhasil ditambahkan ke Galeri Inspirasi!');
    }

    private function deleteCustomInspirationFile(?string $imagePath): void
    {
        if ($imagePath && str_starts_with($imagePath, 'storage/custom_inspirasi/')) {
            Storage::disk('public')->delete(substr($imagePath, strlen('storage/')));
        }
    }

    public function storeCustomInspiration(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
        ], [
            'title.required' => 'Nama / jenis produk inspirasi wajib diisi.',
            'price.required' => 'Harga inspirasi wajib diisi.',
            'image.required' => 'Foto produk inspirasi wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 10 MB.',
        ]);

        $path = 'storage/' . $request->file('image')->store('custom_inspirasi', 'public');
        $config = CustomBuketConfig::load();
        $inspirations = $config['inspirations'] ?? [];

        $inspirations[] = [
            'id' => 'custom-' . time() . '-' . random_int(100, 999),
            'product_id' => null,
            'title' => trim($validated['title']),
            'price' => (int) $validated['price'],
            'description' => trim((string) ($validated['description'] ?? '')),
            'image' => $path,
            'active' => true,
        ];

        $config['inspirations'] = $inspirations;
        CustomBuketConfig::save($config);

        return redirect()->route('admin.custom.index')
            ->with('success', 'Produk inspirasi baru berhasil ditambahkan ke Galeri Inspirasi!');
    }

    public function updateInspiration(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ], [
            'title.required' => 'Nama / jenis produk inspirasi wajib diisi.',
            'price.required' => 'Harga inspirasi wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 10 MB.',
        ]);

        $config = CustomBuketConfig::load();
        $inspirations = $config['inspirations'] ?? [];
        $found = false;

        foreach ($inspirations as &$item) {
            if ((string) ($item['id'] ?? '') === $id) {
                $item['title'] = trim($validated['title']);
                $item['price'] = (int) $validated['price'];
                $item['description'] = trim((string) ($validated['description'] ?? ''));

                if ($request->hasFile('image')) {
                    $this->deleteCustomInspirationFile($item['image'] ?? null);
                    $item['image'] = 'storage/' . $request->file('image')->store('custom_inspirasi', 'public');
                }

                $found = true;
                break;
            }
        }
        unset($item);

        if (!$found) {
            return redirect()->route('admin.custom.index')
                ->with('error', 'Item galeri inspirasi tidak ditemukan.');
        }

        $config['inspirations'] = $inspirations;
        CustomBuketConfig::save($config);

        return redirect()->route('admin.custom.index')
            ->with('success', 'Item galeri inspirasi berhasil diperbarui!');
    }

    public function updateInspirationImage(Request $request, string $id)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
        ], [
            'image.required' => 'Pilih file gambar terlebih dahulu.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 10 MB.',
        ]);

        $config = CustomBuketConfig::load();
        $inspirations = $config['inspirations'] ?? [];
        $found = false;

        foreach ($inspirations as &$item) {
            if ((string) ($item['id'] ?? '') === $id) {
                $this->deleteCustomInspirationFile($item['image'] ?? null);
                $item['image'] = 'storage/' . $request->file('image')->store('custom_inspirasi', 'public');
                $found = true;
                break;
            }
        }
        unset($item);

        if (!$found) {
            return redirect()->route('admin.custom.index')
                ->with('error', 'Item galeri inspirasi tidak ditemukan.');
        }

        $config['inspirations'] = $inspirations;
        CustomBuketConfig::save($config);

        return redirect()->route('admin.custom.index')
            ->with('success', 'Gambar inspirasi berhasil diperbarui!');
    }

    public function destroyInspiration(string $id)
    {
        $config = CustomBuketConfig::load();
        $inspirations = $config['inspirations'] ?? [];

        foreach ($inspirations as $item) {
            if ((string) ($item['id'] ?? '') === $id) {
                $this->deleteCustomInspirationFile($item['image'] ?? null);
            }
        }

        $config['inspirations'] = collect($inspirations)
            ->reject(fn ($item) => (string) ($item['id'] ?? '') === $id)
            ->values()
            ->all();

        CustomBuketConfig::save($config);

        return redirect()->route('admin.custom.index')
            ->with('success', 'Item galeri inspirasi berhasil dihapus.');
    }
}
