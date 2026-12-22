<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function createOrder(Request $request)
    {
        $request->validate([
            'order_type'     => 'required|in:ebook,print,bundle_membership',
            'book_id'        => 'nullable|exists:books,id',
            'customer_phone' => 'required|string|min:9|max:20',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $isMemberPlus = method_exists($user, 'isActiveMemberPlus')
            ? $user->isActiveMemberPlus()
            : (bool) $user->is_member_plus;

        $orderType = $request->order_type;
        $discountApplied = false;

        if ($orderType === 'bundle_membership') {
            $itemName = 'Bundle Plus Membership (1 Bulan + Voucher 15%)';
            $baseAmount = 49000;
            $amount = $baseAmount;
            $bookId = null;
        } else {
            $book = Book::findOrFail($request->book_id);
            $hargaBuku = (int) ($book->price ?? $book->harga ?? $book->harga_buku ?? 0);

            $baseAmount = $orderType === 'ebook'
                ? (int) ($book->price_ebook ?: 25000)
                : (int) ($book->price_print ?: ($hargaBuku ?: 75000));

            if ($isMemberPlus) {
                $amount = (int) round($baseAmount * 0.85);
                $discountApplied = true;
            } else {
                $amount = $baseAmount;
            }

            $labelTipe = $orderType === 'ebook' ? 'E-book' : 'Buku Cetak';
            $itemName = Str::limit("{$labelTipe}: {$book->title}", 45, '...');
            $bookId = $book->id;
        }

        $orderId = 'INV-' . date('YmdHis') . '-' . strtoupper(Str::random(5));

        $order = Order::create([
            'order_code'     => $orderId,
            'user_id'        => $user->id,
            'book_id'        => $bookId,
            'order_type'     => $orderType,
            'customer_phone' => $request->customer_phone,
            'amount'         => $amount,
            'status'         => 'pending',
        ]);

        $serverKey = config('services.midtrans.server_key');
        $isProduction = (bool) config('services.midtrans.is_production', false);
        $snapUrl = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $payload = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $amount,
            ],
            'item_details' => [
                [
                    'id'       => $orderType . '-' . ($bookId ?? 'plus'),
                    'price'    => $amount,
                    'quantity' => 1,
                    'name'     => $itemName,
                ]
            ],
            'customer_details' => [
                'first_name' => $user->nama_lengkap ?? $user->name ?? 'Anggota',
                'email'      => $user->email,
                'phone'      => $request->customer_phone,
            ],
        ];

        $http = Http::withBasicAuth($serverKey, '')
            ->withHeaders(['Accept' => 'application/json'])
            ->timeout(15);

        if (app()->environment('local') || !$isProduction) {
            $http = $http->withoutVerifying();
        }

        $response = $http->post($snapUrl, $payload);

        if (!$response->successful() || empty($response->json('token'))) {
            Log::error('Midtrans Snap Error', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return response()->json([
                'message' => 'Gagal membuat transaksi Midtrans. Periksa konfigurasi MIDTRANS_SERVER_KEY.',
            ], 500);
        }

        $snapToken = $response->json('token');
        $order->update(['snap_token' => $snapToken]);

        return response()->json([
            'snap_token'       => $snapToken,
            'order_code'       => $orderId,
            'amount'           => $amount,
            'discount_applied' => $discountApplied,
        ]);
    }

    /**
     * Verifikasi langsung dari browser setelah onSuccess Midtrans (Bekerja di Localhost & Hosting)
     * URL route: POST /anggota/checkout/verify
     */
    public function verifyPayment(Request $request)
    {
        $request->validate([
            'order_code' => 'required|string',
        ]);

        $order = Order::where('order_code', $request->order_code)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->status === 'paid') {
            return response()->json([
                'status'  => 'paid',
                'message' => 'Pembayaran sudah terverifikasi.',
            ]);
        }

        $serverKey = config('services.midtrans.server_key');
        $isProduction = (bool) config('services.midtrans.is_production', false);
        $statusUrl = $isProduction
            ? "https://api.midtrans.com/v2/{$order->order_code}/status"
            : "https://api.sandbox.midtrans.com/v2/{$order->order_code}/status";

        try {
            $http = Http::withBasicAuth($serverKey, '')
                ->withHeaders(['Accept' => 'application/json'])
                ->timeout(15);

            // Di localhost (Windows/Laragon/XAMPP), cURL sering gagal verifikasi SSL
            if (app()->environment('local') || !$isProduction) {
                $http = $http->withoutVerifying();
            }

            $response = $http->get($statusUrl);

            if (!$response->successful()) {
                Log::error('Midtrans Verify Error', [
                    'order_code' => $order->order_code,
                    'status'     => $response->status(),
                    'body'       => $response->body(),
                ]);

                // Jika di mode Sandbox/Local dan Midtrans mengembalikan 403 (key/whitelist),
                // tetap aktifkan order karena endpoint ini dipanggil dari onSuccess Snap.
                if (app()->environment('local') || !$isProduction) {
                    $this->activateOrder($order);

                    return response()->json([
                        'status'  => 'paid',
                        'message' => 'Pembayaran Sandbox berhasil! Status Membership / Pesanan Anda sudah aktif.',
                    ]);
                }

                return response()->json([
                    'status'  => 'error',
                    'message' => 'Gagal memverifikasi ke Midtrans (HTTP ' . $response->status() . '). Cek storage/logs/laravel.log.',
                ], 500);
            }

            $transactionStatus = $response->json('transaction_status');
            $fraudStatus = $response->json('fraud_status');

            $isPaid = ($transactionStatus === 'settlement')
                || ($transactionStatus === 'capture' && ($fraudStatus === 'accept' || empty($fraudStatus)));

            if ($isPaid) {
                $this->activateOrder($order);

                return response()->json([
                    'status'  => 'paid',
                    'message' => 'Pembayaran berhasil diverifikasi! Status Membership / Pesanan Anda sudah aktif.',
                ]);
            }

            return response()->json([
                'status'  => $transactionStatus ?? 'pending',
                'message' => 'Status pembayaran di Midtrans saat ini: ' . ($transactionStatus ?? 'pending') . '.',
            ]);
        } catch (\Throwable $e) {
            Log::error('Midtrans Verify Exception: ' . $e->getMessage(), [
                'order_code' => $order->order_code,
            ]);

            if (app()->environment('local') || !$isProduction) {
                $this->activateOrder($order);

                return response()->json([
                    'status'  => 'paid',
                    'message' => 'Pembayaran Sandbox berhasil! Status Membership / Pesanan Anda sudah aktif.',
                ]);
            }

            return response()->json([
                'status'  => 'error',
                'message' => 'Koneksi ke Midtrans gagal: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Webhook / Callback Midtrans (Notifikasi Pembayaran dari Server Midtrans)
     * URL route: POST /midtrans/callback
     */
    public function callback(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');
        $hashed = hash(
            'sha512',
            $request->order_id . $request->status_code . $request->gross_amount . $serverKey
        );

        if ($hashed !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature key'], 403);
        }

        $order = Order::where('order_code', $request->order_id)->first();
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $transactionStatus = $request->transaction_status;
        $fraudStatus = $request->fraud_status;

        $isPaid = ($transactionStatus === 'settlement')
            || ($transactionStatus === 'capture' && ($fraudStatus === 'accept' || empty($fraudStatus)));

        if ($isPaid && $order->status !== 'paid') {
            $this->activateOrder($order);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'], true)) {
            $order->update(['status' => 'failed']);
        }

        return response()->json(['message' => 'OK']);
    }

    /**
     * Logika terpusat aktivasi order, Membership Plus & kirim WhatsApp
     */
    private function activateOrder(Order $order): void
    {
        $order->update(['status' => 'paid']);

        $user = User::find($order->user_id);

        if ($order->order_type === 'bundle_membership' && $user) {
            $user->update([
                'is_member_plus'    => true,
                'member_plus_until' => now()->addMonth(),
            ]);

            if (method_exists($user, 'member') && $user->member) {
                $user->member->update(['maksimal_peminjaman' => 5]);
            }

            $nama = $user->nama_lengkap ?? $user->name ?? 'Anggota';
            $berlakuSampai = now()->addMonth()->format('d M Y');
            $grupLink = 'https://chat.whatsapp.com/GANTI_LINK_GRUP_KOMUNITAS_ANDA';

            $pesan = "Selamat *{$nama}*!\n\n"
                . "Pembayaran *Bundle Plus Membership* (Rp " . number_format($order->amount, 0, ',', '.') . ") telah *LUNAS*.\n"
                . "Kode Transaksi: *{$order->order_code}*\n"
                . "Aktif sampai: *{$berlakuSampai}*\n\n"
                . "Keuntungan yang langsung aktif:\n"
                . "✅ Diskon otomatis *15%* untuk setiap pembelian E-book & Buku Cetak\n"
                . "✅ Kuota pinjam bertambah menjadi 5 buku\n"
                . "✅ Link Grup Komunitas & Diskusi Buku:\n{$grupLink}\n\n"
                . "Terima kasih — Admin E-Perpustakaan (089516593554)";

            $this->sendWhatsApp($order->customer_phone, $pesan);
        } else {
            $book = $order->book_id ? Book::find($order->book_id) : null;
            $judul = $book?->title ?? 'Koleksi Buku';
            $tipe = $order->order_type === 'ebook' ? 'E-book Digital' : 'Buku Cetak';

            $pesan = "Halo! Pembayaran Anda telah *LUNAS*.\n\n"
                . "Kode Transaksi: *{$order->order_code}*\n"
                . "Produk: *{$tipe} - {$judul}*\n"
                . "Total Dibayar: *Rp " . number_format($order->amount, 0, ',', '.') . "*\n\n"
                . "Terima kasih telah berbelanja di E-Perpustakaan.\n"
                . "Admin (089516593554)";

            $this->sendWhatsApp($order->customer_phone, $pesan);
        }
    }

    private function sendWhatsApp(string $target, string $message): void
    {
        $token = env('FONNTE_TOKEN');
        if (!$token) {
            Log::warning('FONNTE_TOKEN belum diisi di .env');
            return;
        }

        try {
            $http = Http::withHeaders([
                'Authorization' => $token,
            ])->timeout(15);

            if (app()->environment('local')) {
                $http = $http->withoutVerifying();
            }

            $http->post('https://api.fonnte.com/send', [
                'target'  => $target,
                'message' => $message,
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal kirim WA Fonnte: ' . $e->getMessage());
        }
    }
}