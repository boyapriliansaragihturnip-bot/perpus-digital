<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Normalisasi nomor telepon ke format internasional 628xxx
     */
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

    /**
     * Kirim pesan WhatsApp otomatis via API Fonnte
     */
    public static function send(?string $targetPhone, string $message): bool
    {
        $token = config('services.fonnte.token') ?: env('FONNTE_TOKEN') ?: env('FONNTE_API_TOKEN');
        $phone = self::formatNumber($targetPhone);

        if (!$token) {
            Log::warning('WA gagal: FONNTE_TOKEN / FONNTE_API_TOKEN belum diatur di .env atau config/services.php');
            return false;
        }

        if (!$phone) {
            Log::warning('WA gagal: Nomor tujuan kosong atau tidak valid', ['target' => $targetPhone]);
            return false;
        }

        try {
            $http = Http::withHeaders([
                'Authorization' => $token,
            ])->asForm()->timeout(15);

            if (app()->environment('local')) {
                $http = $http->withoutVerifying();
            }

            $response = $http->post('https://api.fonnte.com/send', [
                'target'      => $phone,
                'message'     => $message,
                'countryCode' => '62',
            ]);

            $body = $response->json();
            $isSuccess = $response->successful() && (($body['status'] ?? false) === true);

            if (!$isSuccess) {
                Log::error('WA Fonnte gagal terkirim', [
                    'target' => $phone,
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return false;
            }

            Log::info('WA Fonnte berhasil terkirim', [
                'target' => $phone,
                'body'   => $body,
            ]);

            return true;
        } catch (\Throwable $e) {
            Log::error('WA Fonnte Exception: ' . $e->getMessage(), [
                'target' => $phone,
            ]);
            return false;
        }
    }
}