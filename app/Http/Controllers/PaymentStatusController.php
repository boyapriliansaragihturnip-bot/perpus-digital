<?php

namespace App\Http\Controllers;

use App\Models\Order; // Ganti dengan nama model transaksi Anda jika berbeda
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Transaction;

class PaymentStatusController extends Controller
{
    public function checkStatus(string $orderId): JsonResponse
    {
        // Konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key', env('MIDTRANS_SERVER_KEY'));
        Config::$isProduction = (bool) config('midtrans.is_production', env('MIDTRANS_IS_PRODUCTION', false));

        $order = Order::with('user')->where('order_id', $orderId)->first();

        if (!$order) {
            return response()->json([
                'status' => 'not_found',
                'message' => 'Pesanan tidak ditemukan.'
            ], 404);
        }

        // Jika di database sudah lunas, langsung kembalikan status paid
        if ($order->status === 'paid') {
            return response()->json([
                'status' => 'paid',
                'message' => 'Pembayaran berhasil! Status Membership / Pesanan Anda langsung aktif.'
            ]);
        }

        try {
            $status = Transaction::status($orderId);
            $transactionStatus = $status->transaction_status ?? 'pending';

            if (in_array($transactionStatus, ['settlement', 'capture'])) {
                $order->status = 'paid';
                if (array_key_exists('paid_at', $order->getAttributes())) {
                    $order->paid_at = now();
                }
                $order->save();

                // Kirim WA otomatis ke nomor anggota (1x saja)
                $waSentFlag = (bool) ($order->wa_sent ?? false);
                if (!$waSentFlag) {
                    $sent = $this->sendWhatsAppAuto($order);
                    if ($sent && array_key_exists('wa_sent', $order->getAttributes())) {
                        $order->wa_sent = true;
                        $order->save();
                    }
                }

                return response()->json([
                    'status' => 'paid',
                    'message' => 'Pembayaran berhasil! Status Membership / Pesanan Anda langsung aktif.'
                ]);
            }

            if (in_array($transactionStatus, ['expire', 'cancel', 'deny'])) {
                $order->status = $transactionStatus;
                $order->save();
            }

            return response()->json(['status' => $transactionStatus]);
        } catch (\Throwable $e) {
            Log::error('Midtrans Check Status Error: ' . $e->getMessage());
            return response()->json(['status' => 'pending']);
        }
    }

    private function sendWhatsAppAuto($order): bool
    {
        $rawPhone = $order->user->no_hp
            ?? $order->user->telepon
            ?? $order->user->phone
            ?? '';

        // Bersihkan selain angka
        $phone = preg_replace('/\D/', '', $rawPhone);

        // Ubah 08... menjadi 628...
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        if (empty($phone)) {
            Log::warning("WA gagal: nomor HP anggota kosong untuk order {$order->order_id}");
            return false;
        }

        $token = env('FONNTE_TOKEN');
        if (empty($token)) {
            Log::warning('WA gagal: FONNTE_TOKEN belum diisi di file .env');
            return false;
        }

        $nama = $order->user->nama_lengkap ?? $order->user->name ?? 'Anggota';
        $total = number_format($order->total_harga ?? $order->total ?? 0, 0, ',', '.');

        $message = "Halo *{$nama}*,\n\n"
            . "Pembayaran untuk pesanan *#{$order->order_id}* sebesar *Rp{$total}* telah *BERHASIL*.\n"
            . "Status Membership / Pesanan Anda sekarang sudah aktif.\n\n"
            . "Terima kasih,\n*E-Perpustakaan*";

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->asForm()->post('https://api.fonnte.com/send', [
                'target' => $phone,
                'message' => $message,
            ]);

            Log::info('Fonnte WA Response', [
                'order_id' => $order->order_id,
                'target' => $phone,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::error('Fonnte WA Exception: ' . $e->getMessage());
            return false;
        }
    }
}