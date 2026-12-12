<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class StoreProfileConfig
{
    private const FILE = 'store_profile.json';

    public static function defaults(): array
    {
        return [
            'store_name' => 'TAC Floristry',
            'store_tagline' => 'BOUQUET & GIFT',
            'store_description' => 'Beautiful flowers, beautiful moments',
            'store_whatsapp' => '6289661159171',
            'store_address' => '',
            'store_logo' => null,
            'admin_avatar' => null,
        ];
    }

    public static function load(): array
    {
        $defaults = self::defaults();

        if (!Storage::disk('local')->exists(self::FILE)) {
            return $defaults;
        }

        $decoded = json_decode(Storage::disk('local')->get(self::FILE), true);

        if (!is_array($decoded)) {
            return $defaults;
        }

        return array_merge($defaults, $decoded);
    }

    public static function save(array $data): void
    {
        $merged = array_merge(self::load(), $data);

        Storage::disk('local')->put(
            self::FILE,
            json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
