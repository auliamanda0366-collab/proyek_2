<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class CustomBuketConfig
{
    private const CONFIG_FILE = 'custom_buket_config.json';

    public static function defaults(): array
    {
        return [
            'categories' => [
                ['name' => 'Bunga Segar', 'description' => 'Harum & alami', 'icon' => 'fa-fan', 'active' => true],
                ['name' => 'Artificial', 'description' => 'Abadi tahan lama', 'icon' => 'fa-gift', 'active' => true],
                ['name' => 'Buket Uang', 'description' => 'Bentuk lipatan rapi', 'icon' => 'fa-money-bill-wave', 'active' => true],
                ['name' => 'Buket Snack', 'description' => 'Cokelat & jajanan', 'icon' => 'fa-candy-cane', 'active' => true],
                ['name' => 'Kombinasi Boneka Graduation', 'description' => 'Boneka kelulusan premium berbunga', 'icon' => 'fa-graduation-cap', 'active' => true],
            ],
            'sizes' => [
                ['name' => 'Small', 'description' => 'Ringkas & manis untuk hadiah harian', 'favorite' => false, 'active' => true, 'is_custom' => false],
                ['name' => 'Medium', 'description' => '8-10 stems penuh & proporsional', 'favorite' => true, 'active' => true, 'is_custom' => false],
                ['name' => 'Large', 'description' => 'Mewah & bervolume untuk momen spesial', 'favorite' => false, 'active' => true, 'is_custom' => false],
                ['name' => 'Custom Ukuran', 'description' => 'Ukuran bebas sesuai permintaan pelanggan', 'favorite' => false, 'active' => true, 'is_custom' => true],
            ],
            'colors' => [
                ['name' => 'Dusty Rose', 'label' => 'Rose', 'hex' => '#d998a7', 'active' => true],
                ['name' => 'Lilac', 'label' => 'Lilac', 'hex' => '#cdb8e8', 'active' => true],
                ['name' => 'Sage', 'label' => 'Sage', 'hex' => '#b5cdb1', 'active' => true],
                ['name' => 'Blue', 'label' => 'Blue', 'hex' => '#a9cbe8', 'active' => true],
                ['name' => 'Cream', 'label' => 'Cream', 'hex' => '#f4e4c9', 'active' => true],
                ['name' => 'White', 'label' => 'White', 'hex' => '#ffffff', 'active' => true],
            ],
            'wrappings' => [
                ['name' => 'Korean Matte Cellophane', 'active' => true],
                ['name' => 'Kraft Vintage Paper', 'active' => true],
            ],
            'ribbons' => [
                ['name' => 'Matching Tone', 'active' => true],
                ['name' => 'Champagne Gold', 'active' => true],
                ['name' => 'Burgundy Velvet', 'active' => true],
            ],
            'budgets' => [
                ['label' => 'Rp 100k - 150k', 'min' => 100000, 'max' => 150000, 'active' => true],
                ['label' => 'Rp 150k - 250k', 'min' => 150000, 'max' => 250000, 'active' => true],
                ['label' => 'Rp 250k - 500k', 'min' => 250000, 'max' => 500000, 'active' => true],
            ],
            'themes' => [
                ['name' => 'Wisuda / Graduation', 'emoji' => '🎓', 'active' => true],
                ['name' => 'Ulang Tahun', 'emoji' => '🎂', 'active' => true],
                ['name' => 'Anniversary', 'emoji' => '💌', 'active' => true],
            ],
            'inspirations' => [
                [
                    'id' => 'insp-1',
                    'title' => 'Mawar Pastel Chic',
                    'price' => 215000,
                    'image' => 'https://images.unsplash.com/photo-1523438885200-e635ba2c371e?w=500&q=85',
                    'active' => true,
                ],
                [
                    'id' => 'insp-2',
                    'title' => 'Money Harmony',
                    'price' => 245000,
                    'image' => 'https://images.unsplash.com/photo-1563241527-3004b7be0ffd?w=500&q=85',
                    'active' => true,
                ],
                [
                    'id' => 'insp-3',
                    'title' => 'Graduation Bloom',
                    'price' => 260000,
                    'image' => 'https://images.unsplash.com/photo-1561181286-d3fee7d55364?w=500&q=85',
                    'active' => true,
                ],
            ],
        ];
    }

    public static function load(): array
    {
        $defaults = self::defaults();

        if (!Storage::disk('local')->exists(self::CONFIG_FILE)) {
            return $defaults;
        }

        $decoded = json_decode(Storage::disk('local')->get(self::CONFIG_FILE), true);

        if (!is_array($decoded)) {
            return $defaults;
        }

        foreach ($defaults as $key => $defaultItems) {
            if (!isset($decoded[$key]) || !is_array($decoded[$key])) {
                $decoded[$key] = $defaultItems;
            }
        }

        // Pastikan opsi Custom Ukuran tersedia pada konfigurasi lama yang belum memilikinya
        $hasCustomSize = collect($decoded['sizes'] ?? [])->contains(function ($item) {
            $name = strtolower((string) ($item['name'] ?? ''));

            return !empty($item['is_custom']) || str_contains($name, 'custom');
        });

        if (!$hasCustomSize) {
            $decoded['sizes'][] = [
                'name' => 'Custom Ukuran',
                'description' => 'Ukuran bebas sesuai permintaan pelanggan',
                'favorite' => false,
                'active' => true,
                'is_custom' => true,
            ];
        }

        return $decoded;
    }

    public static function save(array $config): void
    {
        Storage::disk('local')->put(
            self::CONFIG_FILE,
            json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
