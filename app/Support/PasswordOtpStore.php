<?php

namespace App\Support;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PasswordOtpStore
{
    private const FILE = 'password_reset_otps.json';
    private const TTL_SECONDS = 600;
    private const RESEND_COOLDOWN_SECONDS = 30;
    private const MAX_ATTEMPTS = 5;

    private static function loadAll(): array
    {
        if (!Storage::disk('local')->exists(self::FILE)) {
            return [];
        }

        $decoded = json_decode(Storage::disk('local')->get(self::FILE), true);

        return is_array($decoded) ? $decoded : [];
    }

    private static function saveAll(array $data): void
    {
        Storage::disk('local')->put(self::FILE, json_encode($data, JSON_PRETTY_PRINT));
    }

    private static function makeKey(string $portal, string $email): string
    {
        return strtolower(trim($portal)) . ':' . strtolower(trim($email));
    }

    public static function canResend(string $portal, string $email): int
    {
        $all = self::loadAll();
        $key = self::makeKey($portal, $email);
        $record = $all[$key] ?? null;

        if (!is_array($record) || empty($record['sent_at'])) {
            return 0;
        }

        $elapsed = time() - (int) $record['sent_at'];

        return $elapsed < self::RESEND_COOLDOWN_SECONDS
            ? (self::RESEND_COOLDOWN_SECONDS - $elapsed)
            : 0;
    }

    public static function issue(string $portal, string $email): array
    {
        $all = self::loadAll();
        $key = self::makeKey($portal, $email);
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $token = bin2hex(random_bytes(32));
        $now = time();

        $all[$key] = [
            'code_hash' => Hash::make($code),
            'token_hash' => hash('sha256', $token),
            'expires_at' => $now + self::TTL_SECONDS,
            'attempts' => 0,
            'sent_at' => $now,
        ];

        self::saveAll($all);

        return [
            'code' => $code,
            'token' => $token,
            'expires_minutes' => (int) (self::TTL_SECONDS / 60),
        ];
    }

    public static function verify(string $portal, string $email, string $code): array
    {
        $all = self::loadAll();
        $key = self::makeKey($portal, $email);
        $record = $all[$key] ?? null;

        if (!is_array($record) || empty($record['code_hash'])) {
            return [
                'ok' => false,
                'message' => 'Kode verifikasi belum diminta atau sudah kedaluwarsa. Silakan kirim ulang kode.',
            ];
        }

        if (time() > (int) ($record['expires_at'] ?? 0)) {
            unset($all[$key]);
            self::saveAll($all);

            return [
                'ok' => false,
                'message' => 'Kode verifikasi sudah kedaluwarsa. Silakan minta kode baru.',
            ];
        }

        $attempts = (int) ($record['attempts'] ?? 0);
        if ($attempts >= self::MAX_ATTEMPTS) {
            unset($all[$key]);
            self::saveAll($all);

            return [
                'ok' => false,
                'message' => 'Terlalu banyak percobaan salah. Silakan kirim ulang kode verifikasi baru.',
            ];
        }

        if (!Hash::check(trim($code), (string) $record['code_hash'])) {
            $attempts++;
            if ($attempts >= self::MAX_ATTEMPTS) {
                unset($all[$key]);
                self::saveAll($all);

                return [
                    'ok' => false,
                    'message' => 'Kode verifikasi salah dan batas percobaan habis. Silakan minta kode baru.',
                ];
            }

            $record['attempts'] = $attempts;
            $all[$key] = $record;
            self::saveAll($all);

            return [
                'ok' => false,
                'message' => 'Kode verifikasi tidak sesuai. Silakan periksa kembali Gmail Anda.',
            ];
        }

        return [
            'ok' => true,
            'message' => 'Kode verifikasi valid.',
        ];
    }

    public static function verifyToken(string $portal, string $email, string $token): array
    {
        $all = self::loadAll();
        $key = self::makeKey($portal, $email);
        $record = $all[$key] ?? null;

        if (!is_array($record) || empty($record['token_hash'])) {
            return [
                'ok' => false,
                'message' => 'Tautan reset kata sandi belum diminta atau sudah kedaluwarsa.',
            ];
        }

        if (time() > (int) ($record['expires_at'] ?? 0)) {
            unset($all[$key]);
            self::saveAll($all);

            return [
                'ok' => false,
                'message' => 'Tautan reset kata sandi sudah kedaluwarsa. Silakan kirim ulang email.',
            ];
        }

        $incomingHash = hash('sha256', trim($token));
        if (!hash_equals((string) $record['token_hash'], $incomingHash)) {
            return [
                'ok' => false,
                'message' => 'Tautan reset kata sandi tidak valid.',
            ];
        }

        return [
            'ok' => true,
            'message' => 'Tautan verifikasi Gmail valid.',
        ];
    }

    public static function clear(string $portal, string $email): void
    {
        $all = self::loadAll();
        $key = self::makeKey($portal, $email);
        unset($all[$key]);
        self::saveAll($all);
    }
}
