<?php

namespace App\Services;

use Illuminate\Http\Request;

class SvgCaptchaService
{
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    /**
     * Generate kode CAPTCHA baru dan simpan ke session Laravel untuk konteks tertentu.
     */
    public function generate(Request $request, string $context = 'default'): array
    {
        $length = random_int(5, 6);
        $code = '';
        $max = strlen(self::ALPHABET) - 1;
        for ($i = 0; $i < $length; $i++) {
            $code .= self::ALPHABET[random_int(0, $max)];
        }

        $request->session()->put($this->sessionKey($context), [
            'code' => strtoupper($code),
            'created_at' => now()->timestamp,
        ]);

        return [
            'code' => $code,
            'svg' => $this->renderSvg($code),
        ];
    }

    /**
     * Validasi input CAPTCHA dan langsung regenerasi agar sekali pakai (anti-replay).
     */
    public function verifyAndConsume(Request $request, ?string $input, string $context = 'default'): bool
    {
        $key = $this->sessionKey($context);
        $stored = $request->session()->pull($key);

        if (! is_array($stored) || empty($stored['code'])) {
            return false;
        }

        // Kedaluwarsa 15 menit
        if ((now()->timestamp - (int) ($stored['created_at'] ?? 0)) > 900) {
            return false;
        }

        $candidate = strtoupper(trim((string) $input));
        if ($candidate === '') {
            return false;
        }

        return hash_equals((string) $stored['code'], $candidate);
    }

    /**
     * Render CAPTCHA SVG lokal offline bernuansa palet hijau padi & krem hangat.
     */
    public function renderSvg(string $code): string
    {
        $width = 190;
        $height = 54;
        $palette = ['#1E3A2A', '#2D4F38', '#8C4A27', '#3E6B38', '#7A4C10'];

        $noiseLines = '';
        for ($i = 0; $i < 6; $i++) {
            $x1 = random_int(0, $width);
            $y1 = random_int(0, $height);
            $x2 = random_int(0, $width);
            $y2 = random_int(0, $height);
            $cx = random_int(20, $width - 20);
            $cy = random_int(6, $height - 6);
            $stroke = $palette[random_int(0, count($palette) - 1)];
            $noiseLines .= sprintf(
                '<path d="M%d %d Q%d %d %d %d" fill="none" stroke="%s" stroke-width="1.3" opacity="0.28"/>',
                $x1, $y1, $cx, $cy, $x2, $y2, $stroke
            );
        }

        $dots = '';
        for ($i = 0; $i < 24; $i++) {
            $dots .= sprintf(
                '<circle cx="%d" cy="%d" r="%.1f" fill="#5E8C54" opacity="0.25"/>',
                random_int(4, $width - 4),
                random_int(4, $height - 4),
                random_int(8, 22) / 10
            );
        }

        $len = strlen($code);
        $step = ($width - 34) / max(1, $len);
        $charsSvg = '';
        for ($i = 0; $i < $len; $i++) {
            $x = (int) round(20 + ($i * $step) + random_int(-2, 3));
            $y = random_int(33, 39);
            $rot = random_int(-18, 18);
            $color = $palette[random_int(0, count($palette) - 1)];
            $size = random_int(23, 27);
            $ch = htmlspecialchars($code[$i], ENT_QUOTES, 'UTF-8');

            $charsSvg .= sprintf(
                '<text x="%d" y="%d" font-family="Georgia, serif" font-size="%d" font-weight="700" fill="%s" transform="rotate(%d %d %d)">%s</text>',
                $x, $y, $size, $color, $rot, $x, $y, $ch
            );
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $width . '" height="' . $height . '" viewBox="0 0 ' . $width . ' ' . $height . '" role="img" aria-label="Kode keamanan CAPTCHA">'
            . '<rect width="' . $width . '" height="' . $height . '" rx="10" fill="#F3ECDE"/>'
            . '<rect x="1" y="1" width="' . ($width - 2) . '" height="' . ($height - 2) . '" rx="9" fill="none" stroke="#1E3A2A" stroke-opacity="0.16"/>'
            . $dots
            . $noiseLines
            . $charsSvg
            . '</svg>';
    }

    private function sessionKey(string $context): string
    {
        return 'dei_captcha_' . preg_replace('/[^a-z0-9_]/i', '', $context);
    }
}
