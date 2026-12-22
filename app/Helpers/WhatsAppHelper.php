<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;

class WhatsAppHelper
{
    public static function formatNumber(?string $phone): ?string
    {
        if (!$phone) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $phone);
        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    public static function buildUrl(?string $phone, string $message): ?string
    {
        $number = self::formatNumber($phone);
        if (!$number) {
            return null;
        }

        return 'https://wa.me/' . $number . '?text=' . urlencode($message);
    }

    /**
     * Opsional: Kirim otomatis di background via API Fonnte (isi FONNTE_TOKEN di .env)
     */
    public static function sendViaFonnte(?string $phone, string $message): bool
    {
        $token = config('services.fonnte.token');
        $number = self::formatNumber($phone);

        if (!$token || !$number) {
            return false;
        }

        $response = Http::withHeaders([
            'Authorization' => $token,
        ])->post('https://api.fonnte.com/send', [
            'target'  => $number,
            'message' => $message,
        ]);

        return $response->successful();
    }
}