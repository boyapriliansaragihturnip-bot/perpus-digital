<?php

namespace App\Helpers;

use App\Services\WhatsAppService;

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
     * Kirim otomatis di background via API Fonnte
     */
    public static function sendViaFonnte(?string $phone, string $message): bool
    {
        $number = self::formatNumber($phone);
        if (!$number) {
            return false;
        }

        return WhatsAppService::send($number, $message);
    }
}