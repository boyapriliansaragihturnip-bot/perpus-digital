<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public static function send(string $targetPhone, string $message): bool
    {
        $token = config('services.fonnte.token');
        if (!$token) {
            Log::warning('WA gagal: FONNTE_API_TOKEN belum diatur di .env');
            return false;
        }

        // Normalisasi nomor ke format 628xxx
        $phone = preg_replace('/[^0-9]/', '', $targetPhone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $response = Http::withHeaders([
            'Authorization' => $token,
        ])->asForm()->post('https://api.fonnte.com/send', [
            'target' => $phone,
            'message' => $message,
        ]);

        return $response->successful();
    }
}