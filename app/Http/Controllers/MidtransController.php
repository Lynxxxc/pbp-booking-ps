<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\MenuOrder;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    /**
     * Buat token Snap untuk membayar booking milik pengguna yang login.
     * Dipanggil dari tombol "Bayar QRIS" di halaman Booking Saya.
     */
    public function token(Booking $booking)
    {
        abort_unless((string) $booking->user_id === (string) auth()->id() || in_array(auth()->user()->role ?? null, ['pegawai', 'admin'], true), 403);
        abort_if(in_array($booking->status, ['cancelled', 'done'], true), 422, 'Booking ini sudah tidak bisa dibayar.');

        $payment = Payment::where('booking_id', (string) $booking->_id)->first();
        abort_unless($payment, 404, 'Data pembayaran tidak ditemukan.');
        abort_if($payment->status === 'paid', 422, 'Booking ini sudah lunas.');

        $serverKey = config('services.midtrans.server_key');
        if (! $serverKey) {
            return response()->json(['error' => 'Pembayaran online belum dikonfigurasi.'], 503);
        }

        // order_id harus unik di Midtrans; tiap percobaan bayar dibuatkan baru
        // dan disimpan di payment supaya notifikasi bisa dicocokkan.
        $orderId = 'SP-' . $booking->_id . '-' . time();
        $amount = (int) $payment->amount;

        $user = auth()->user();
        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->post($this->snapUrl() . '/snap/v1/transactions', [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $amount,
                ],
                'customer_details' => [
                    'first_name' => $user->name ?? 'Pengguna',
                    'email' => $user->email ?? null,
                    'phone' => $user->phone ?? null,
                ],
                'callbacks' => ['finish' => route('booking.saya')],
                'enabled_payments' => ['other_qris', 'bca_va', 'bri_va', 'bni_va', 'permata_va', 'credit_card', 'shopeepay', 'dana', 'ovo', 'alfamart', 'indomaret', 'akulaku', 'kredivo'],
                'item_details' => [[
                    'id' => (string) $booking->_id,
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => 'Sewa PlayStation Save Point',
                ]],
            ]);

        if (! $response->successful() || ! $response->json('token')) {
            Log::warning('Midtrans token gagal', ['status' => $response->status(), 'body' => $response->body()]);

            return response()->json(['error' => 'Gagal membuat pembayaran, coba lagi sebentar lagi.'], 502);
        }

        $payment->update([
            'midtrans_order_id' => $orderId,
            'method' => 'qris',
        ]);

        return response()->json(['token' => $response->json('token')]);
    }

    /**
     * Notifikasi (webhook) dari Midtrans setelah status transaksi berubah.
     * URL ini didaftarkan di dashboard Midtrans > Settings > Payment.
     */
    public function notifikasi(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');
        $orderId = (string) $request->input('order_id');
        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $signature = (string) $request->input('signature_key');

        Log::info("Midtrans notifikasi masuk", ["order_id" => $orderId, "status" => $request->input("transaction_status")]);

        $signingKeys = array_filter([
            config('services.midtrans.signature_key'),
            $serverKey,
        ]);
        $valid = false;
        foreach ($signingKeys as $key) {
            if (hash_equals(hash('sha512', $orderId . $statusCode . $grossAmount . $key), $signature)) {
                $valid = true;
                break;
            }
        }
        Log::info('Midtrans signature', ['order_id' => $orderId, 'valid' => $valid]);
        abort_unless($valid, 403, 'Signature tidak valid.');

        $payment = Payment::where('midtrans_order_id', $orderId)->first();
        if (! $payment) {
            // Mungkin pembayaran checkout menu (keranjang makanan/minuman).
            $menuOrders = MenuOrder::where('midtrans_order_id', $orderId)->get();
            if ($menuOrders->isNotEmpty()) {
                $status = (string) $request->input('transaction_status');
                $fraud = (string) $request->input('fraud_status', 'accept');
                if (in_array($status, ['settlement', 'capture'], true) && $fraud === 'accept') {
                    MenuOrder::where('midtrans_order_id', $orderId)
                        ->update(['payment_status' => 'paid']);
                }

                return response()->json(['ok' => true]);
            }

            // Tetap balas 200 supaya Midtrans tidak mengirim ulang terus.
            Log::warning('Midtrans notifikasi order tidak dikenal', ['order_id' => $orderId]);

            return response()->json(['ok' => true]);
        }

        $status = (string) $request->input('transaction_status');
        $fraud = (string) $request->input('fraud_status', 'accept');

        if (in_array($status, ['settlement', 'capture'], true) && $fraud === 'accept') {
            $payment->update([
                'status' => 'paid',
                'method' => $this->metodeDariNotifikasi($request),
                'paid_at' => now(),
            ]);
        }
        // expire/cancel/deny: payment dibiarkan pending supaya pengguna
        // bisa mencoba bayar lagi dengan token baru.

        return response()->json(['ok' => true]);
    }

    private function snapUrl(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';
    }

    private function metodeDariNotifikasi(Request $request): string
    {
        return match ($request->input('payment_type')) {
            'qris' => 'qris',
            'bank_transfer', 'echannel', 'permata_va' => 'va',
            'credit_card' => 'kartu',
            'gopay', 'shopeepay', 'dana', 'ovo' => 'e-wallet',
            'cstore' => 'retail',
            default => 'qris',
        };
    }

    /**
     * QRIS langsung via Core API dengan acquirer ShopeePay.
     * Snap Other QRIS terkunci acquirer GoPay (auto-configured) dan
     * simulator sandbox menolaknya; jalur ini QR-nya bisa dibayar simulator.
     */
    public function qris(Request $request, Booking $booking)
    {
        abort_unless((string) $booking->user_id === (string) auth()->id() || in_array(auth()->user()->role ?? null, ['pegawai', 'admin'], true), 403);
        abort_if(in_array($booking->status, ['cancelled', 'done'], true), 422, 'Booking ini sudah tidak bisa dibayar.');

        $payment = Payment::where('booking_id', (string) $booking->_id)->first();
        abort_unless($payment, 404, 'Data pembayaran tidak ditemukan.');
        abort_if($payment->status === 'paid', 422, 'Booking ini sudah lunas.');
        $amount = (int) $payment->amount;
        $orderId = 'SP-' . $booking->_id . '-' . now()->timestamp;

        $apiUrl = config('services.midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        $response = Http::withBasicAuth(config('services.midtrans.server_key'), '')
            ->post($apiUrl . '/v2/charge', [
                'payment_type' => 'qris',
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $amount,
                ],
                'qris' => ['acquirer' => 'airpay shopee'],
                'item_details' => [[
                    'id' => (string) $booking->_id,
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => 'Sewa PlayStation Save Point',
                ]],
            ]);

        $qrUrl = collect($response->json('actions', []))
            ->firstWhere('name', 'generate-qr-code')['url'] ?? null;

        if (! $response->successful() || ! $qrUrl) {
            Log::warning('Midtrans QRIS gagal', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return response()->json(['error' => 'Gagal membuat QRIS, coba lagi sebentar lagi.'], 502);
        }

        $payment->update([
            'midtrans_order_id' => $orderId,
            'method' => 'qris',
        ]);

        return response()->json([
            'qr_url' => $qrUrl,
            'amount' => $amount,
            'status_url' => route('booking.status-bayar', $booking),
        ]);
    }

    public function statusBayar(Request $request, Booking $booking)
    {
        abort_unless((string) $booking->user_id === (string) $request->user()->_id || in_array($request->user()->role ?? null, ['pegawai', 'admin'], true), 403);

        $payment = Payment::where('booking_id', (string) $booking->_id)
            ->orWhere('booking_id', $booking->_id)
            ->first();

        return response()->json(['paid' => $payment && $payment->status === 'paid']);
    }
}
