<?php

namespace App\Support;

class OrderNoteParser
{
    /**
     * Memisahkan catatan_custom menjadi:
     * - kartu_ucapan: murni isi kartu ucapan / catatan pribadi pelanggan
     * - rincian_item: daftar detail ukuran / spesifikasi buket (terpisah dari kartu ucapan)
     */
    public static function parse(?string $rawNote): array
    {
        $raw = trim((string) ($rawNote ?? ''));
        if ($raw === '') {
            return [
                'kartu_ucapan' => '',
                'rincian_item' => [],
            ];
        }

        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        $kartuLines = [];
        $itemDetails = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            $isExplicitDetail = str_starts_with($line, '[DETAIL]');
            if ($isExplicitDetail) {
                $line = trim(substr($line, strlen('[DETAIL]')));
            }

            $looksLikeItemDetail = $isExplicitDetail
                || preg_match('/:\s*Ukuran\s*:/i', $line) === 1
                || preg_match('/:\s*Ukuran\s+(Small|Medium|Large|Custom)/i', $line) === 1
                || str_contains($line, ' • Warna:')
                || str_contains($line, ' • Wrapping:')
                || preg_match('/\((Small|Medium|Large)\)\s*:\s*Ukuran/i', $line) === 1;

            if ($looksLikeItemDetail) {
                $segments = array_map('trim', explode(' | ', $line));
                foreach ($segments as $seg) {
                    if ($seg === '') {
                        continue;
                    }

                    // Jika custom buket punya bagian Ucapan: "...", pindahkan ke kartu_ucapan
                    if (preg_match('/(?:•\s*)?Ucapan:\s*"([^"]+)"/u', $seg, $m)) {
                        $extractedUcapan = trim($m[1]);
                        if ($extractedUcapan !== '') {
                            $kartuLines[] = $extractedUcapan;
                        }
                        $seg = trim(preg_replace('/\s*•?\s*Ucapan:\s*"[^"]+"/u', '', $seg));
                        $seg = trim($seg, " •");
                    }

                    // Rapikan format berulang seperti "Rose Bouquet (Large): Ukuran: Large" -> "Rose Bouquet — Ukuran Large"
                    $seg = preg_replace('/\s*\((Small|Medium|Large)\)\s*:\s*Ukuran\s*:?\s*\1\b/i', ' — Ukuran $1', $seg);
                    $seg = preg_replace('/:\s*Ukuran\s*:\s*/i', ' — Ukuran ', $seg);

                    if ($seg !== '') {
                        $itemDetails[] = $seg;
                    }
                }
            } else {
                $kartuLines[] = $line;
            }
        }

        return [
            'kartu_ucapan' => implode("\n", array_unique($kartuLines)),
            'rincian_item' => array_values(array_unique($itemDetails)),
        ];
    }
}
