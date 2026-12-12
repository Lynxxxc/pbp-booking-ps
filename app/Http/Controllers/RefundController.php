<?php

namespace App\Http\Controllers;

use App\Mail\RefundInfo;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class RefundController extends Controller
{
    /** Pengguna meminta refund untuk booking yang sudah lunas online. */
    public function minta(Request $request, Booking $booking)
    {
        abort_unless((string) $booking->user_id === (string) auth()->id(), 403);

        $payment = Payment::whereIn('booking_id', Booking::bentukId($booking->_id))->first();

        if (! $payment || $payment->status !== 'paid' || ! $payment->midtrans_order_id) {
            return back()->withErrors(['refund' => 'Hanya pembayaran online yang sudah lunas yang bisa diminta refund.']);
        }
        if (in_array($booking->status, ['active', 'done'], true)) {
            return back()->withErrors(['refund' => 'Booking yang sudah berjalan/selesai tidak bisa direfund.']);
        }
        if (($payment->refund_status ?? null) === 'diminta') {
            return back()->withErrors(['refund' => 'Permintaan refund kamu sedang diproses pegawai.']);
        }

        $payment->update([
            'refund_status' => 'diminta',
            'refund_diminta_at' => now(),
        ]);

        $this->kirimEmail($booking, $payment, 'diminta');

        return back()->with('success', 'Permintaan refund terkirim. Pegawai akan memeriksa dan kamu dikabari lewat email.');
    }

    /** Pegawai menyetujui: dana dikembalikan lewat API refund Midtrans. */
    public function setujui(Booking $booking)
    {
        $payment = Payment::whereIn('booking_id', Booking::bentukId($booking->_id))->first();

        if (! $payment || ($payment->refund_status ?? null) !== 'diminta') {
            return back()->withErrors(['refund' => 'Tidak ada permintaan refund untuk booking ini.']);
        }

        $apiUrl = config('services.midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        $response = Http::withBasicAuth(config('services.midtrans.server_key'), '')
            ->post($apiUrl . '/v2/' . $payment->midtrans_order_id . '/refund', [
                'refund_key' => 'refund-' . $payment->midtrans_order_id,
                'amount' => (int) $payment->amount,
                'reason' => 'Pembatalan booking Save Point PlayStation',
            ]);

        if (! $response->successful()) {
            Log::warning('Refund Midtrans gagal', [
                'order_id' => $payment->midtrans_order_id,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return back()->withErrors(['refund' => 'Refund ditolak Midtrans: ' . ($response->json('status_message') ?? 'coba lagi nanti')]);
        }

        $payment->update([
            'status' => 'refunded',
            'refund_status' => 'disetujui',
            'refund_at' => now(),
        ]);
        $booking->update(['status' => 'cancelled']);

        $terkirim = $this->kirimEmail($booking, $payment, 'disetujui');

        return back()->with('success', 'Refund disetujui, dana dikembalikan ke pengguna.' . ($terkirim ? ' Email pemberitahuan terkirim.' : ''));
    }

    /** Pegawai menolak permintaan refund. */
    public function tolak(Booking $booking)
    {
        $payment = Payment::whereIn('booking_id', Booking::bentukId($booking->_id))->first();

        if (! $payment || ($payment->refund_status ?? null) !== 'diminta') {
            return back()->withErrors(['refund' => 'Tidak ada permintaan refund untuk booking ini.']);
        }

        $payment->update(['refund_status' => 'ditolak']);
        $this->kirimEmail($booking, $payment, 'ditolak');

        return back()->with('success', 'Permintaan refund ditolak, pengguna dikabari lewat email.');
    }

    private function kirimEmail(Booking $booking, Payment $payment, string $status): bool
    {
        $penyewa = User::whereIn('_id', Booking::bentukId($booking->user_id))->first();
        if (! $penyewa || ! $penyewa->email || Str::endsWith($penyewa->email, '.local')) {
            return false;
        }

        try {
            Mail::to($penyewa->email)->send(new RefundInfo($booking, $penyewa, $payment, $status));

            return true;
        } catch (\Throwable $e) {
            Log::warning('Email refund gagal terkirim: ' . $e->getMessage());

            return false;
        }
    }
}
