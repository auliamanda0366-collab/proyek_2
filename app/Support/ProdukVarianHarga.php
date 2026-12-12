<?php

namespace App\Support;

use App\Models\Produk;
use Illuminate\Support\Facades\Storage;

class ProdukVarianHarga
{
    private const FILE = 'produk_varian_harga.json';

    public static function loadAll(): array
    {
        if (!Storage::disk('local')->exists(self::FILE)) {
            return [];
        }

        $decoded = json_decode(Storage::disk('local')->get(self::FILE), true);

        return is_array($decoded) ? $decoded : [];
    }

    public static function getForProduk(Produk $produk, ?array $all = null): array
    {
        $all = $all ?? self::loadAll();
        $saved = $all[(string) $produk->id_produk] ?? [];
        $base = max(0, (int) ($produk->harga_produk ?? 0));

        $medium = isset($saved['medium']) && $saved['medium'] !== null
            ? (int) $saved['medium']
            : (isset($produk->harga_medium) && $produk->harga_medium !== null ? (int) $produk->harga_medium : $base);

        $small = isset($saved['small']) && $saved['small'] !== null
            ? (int) $saved['small']
            : (isset($produk->harga_small) && $produk->harga_small !== null ? (int) $produk->harga_small : $medium);

        $large = isset($saved['large']) && $saved['large'] !== null
            ? (int) $saved['large']
            : (isset($produk->harga_large) && $produk->harga_large !== null ? (int) $produk->harga_large : $medium);

        return [
            'small' => $small,
            'medium' => $medium,
            'large' => $large,
        ];
    }

    public static function save(int $idProduk, int $small, int $medium, int $large): void
    {
        $all = self::loadAll();
        $all[(string) $idProduk] = [
            'small' => $small,
            'medium' => $medium,
            'large' => $large,
        ];

        Storage::disk('local')->put(self::FILE, json_encode($all, JSON_PRETTY_PRINT));
    }

    public static function delete(int $idProduk): void
    {
        $all = self::loadAll();
        unset($all[(string) $idProduk]);

        Storage::disk('local')->put(self::FILE, json_encode($all, JSON_PRETTY_PRINT));
    }

    public static function minPrice(array $prices): int
    {
        return (int) min($prices['small'] ?? 0, $prices['medium'] ?? 0, $prices['large'] ?? 0);
    }

    public static function maxPrice(array $prices): int
    {
        return (int) max($prices['small'] ?? 0, $prices['medium'] ?? 0, $prices['large'] ?? 0);
    }

    public static function formatRange(array $prices): string
    {
        $min = self::minPrice($prices);
        $max = self::maxPrice($prices);

        if ($min === $max) {
            return 'Rp ' . number_format($min, 0, ',', '.');
        }

        return 'Rp ' . number_format($min, 0, ',', '.') . ' - Rp ' . number_format($max, 0, ',', '.');
    }
}
