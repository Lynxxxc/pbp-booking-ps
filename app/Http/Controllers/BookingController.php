<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Review;
use App\Models\PsUnit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BookingController extends Controller
{
    public function create(Request $request, PsUnit $unit)
    {
        $tertunda = $request->session()->pull('booking_tertunda', []);
        if (($tertunda['unit_id'] ?? null) !== (string) $unit->_id) {
            $tertunda = [];
        }

        return view('booking.form', ['unit' => $unit, 'tertunda' => $tertunda]);
    }

    public function store(Request $request, PsUnit $unit)
    {
        // Akun tamu bersama hanya untuk melihat-lihat: form boleh dibuka,
        // tapi menyelesaikan booking wajib akun sendiri. Sesi tamu diakhiri
        // dan pengguna diarahkan ke halaman login dengan pesan penjelasan.
        if (auth()->user()->email === 'tamu@savepoint.local') {
            // Pilihan unit + jadwal disimpan supaya setelah login pengguna
            // kembali ke form yang sama tanpa memilih ulang dari awal.
            $tertunda = [
                'unit_id' => (string) $unit->_id,
                'tanggal' => $request->input('tanggal'),
                'jam_mulai' => $request->input('jam_mulai'),
                'durasi' => $request->input('durasi'),
                'metode' => $request->input('metode'),
                'phone' => $request->input('phone'),
            ];

            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->put('booking_tertunda', $tertunda);
            $request->session()->put('url.intended', route('booking.create', $unit));

            return redirect()->route('login')
                ->withErrors(['email' => 'Kamu masuk sebagai tamu. Silakan login atau daftar dengan akun sendiri untuk melanjutkan booking ' . $unit->name . ' — pilihanmu sudah kami simpan.']);
        }

        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'durasi' => ['required', 'integer', 'min:1', 'max:12'],
            'metode' => ['required', 'in:cash,qris,e-wallet'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'pakai_poin' => ['nullable', 'boolean'],
        ]);

        $start = Carbon::parse($data['tanggal'] . ' ' . $data['jam_mulai']);
        $end = $start->copy()->addHours((int) $data['durasi']);

        if ($start->lt(now()->subMinutes(15))) {
            return back()->withInput()
                ->withErrors(['jam_mulai' => 'Waktu mulai sudah lewat. Pilih waktu lain.']);
        }

        if (Booking::adaBentrok($unit->_id, $start, $end)) {
            return back()->withInput()
                ->withErrors(['jam_mulai' => 'Unit ini sudah dibooking di jam tersebut. Coba jam atau unit lain.']);
        }

        // Nomor HP dari form disimpan ke profil penyewa, supaya booking
        // berikutnya tidak perlu mengisi lagi dan pegawai punya nomor
        // yang bisa dihubungi untuk booking ini.
        $phone = isset($data['phone']) ? trim($data['phone']) : '';
        if ($phone !== '' && $phone !== (string) (auth()->user()->phone ?? '')) {
            auth()->user()->update(['phone' => $phone]);
        }

        $subtotal = (int) $unit->price_per_hour * (int) $data['durasi'];

        // Diskon dari poin loyalty (jika dipilih). Tidak boleh melebihi total
        // dan tidak boleh melebihi saldo poin pengguna.
        $user = auth()->user();
        $diskon = 0;
        $poinDipakai = 0;
        if (! empty($data['pakai_poin']) && (int) $user->poin > 0) {
            $poinDipakai = min((int) $user->poin, (int) ceil($subtotal / Booking::RUPIAH_PER_POIN));
            $diskon = min($poinDipakai * Booking::RUPIAH_PER_POIN, $subtotal);
            $poinDipakai = (int) ceil($diskon / Booking::RUPIAH_PER_POIN);
        }
        $total = $subtotal - $diskon;

        $booking = Booking::create([
            'user_id' => (string) auth()->id(),
            'ps_unit_id' => (string) $unit->_id,
            'start_time' => $start,
            'end_time' => $end,
            'total_price' => $total,
            'status' => 'pending',
            'poin_dipakai' => $poinDipakai,
        ]);

        if ($poinDipakai > 0) {
            $user->decrement('poin', $poinDipakai);
        }

        Payment::create([
            'booking_id' => (string) $booking->_id,
            'amount' => $total,
            'method' => $data['metode'],
            'status' => 'pending',
        ]);

        $pesan = 'Booking berhasil dibuat dan menunggu konfirmasi pegawai. Total: Rp ' . number_format($total, 0, ',', '.');
        if ($diskon > 0) {
            $pesan .= ' (diskon poin Rp ' . number_format($diskon, 0, ',', '.') . ', pakai ' . $poinDipakai . ' poin)';
        }

        return redirect()->route('booking.saya')->with('success', $pesan);
    }

    public function saya()
    {
        $bookings = Booking::whereIn('user_id', Booking::bentukId(auth()->id()))
            ->orderByDesc('start_time')
            ->get();

        $units = PsUnit::all()->keyBy(fn ($u) => (string) $u->_id);
        $payments = Payment::whereIn('booking_id', $bookings->map(fn ($b) => (string) $b->_id)->all())
            ->get()
            ->keyBy('booking_id');

        $reviews = Review::whereIn('booking_id', $bookings->map(fn ($b) => (string) $b->_id)->all())
            ->get()
            ->keyBy('booking_id');

        return view('booking.saya', compact('bookings', 'units', 'payments', 'reviews'));
    }

    public function batal(Booking $booking)
    {
        if (! in_array((string) $booking->user_id, array_map('strval', Booking::bentukId(auth()->id())), true)) {
            abort(403);
        }

        if (! in_array($booking->status, ['pending', 'confirmed'], true)) {
            return back()->withErrors(['booking' => 'Booking ini sudah tidak bisa dibatalkan.']);
        }

        if ($booking->start_time->lt(now())) {
            return back()->withErrors(['booking' => 'Booking yang waktunya sudah lewat tidak bisa dibatalkan.']);
        }

        $booking->update(['status' => 'cancelled']);

        // Kembalikan poin yang dipakai untuk diskon booking ini.
        if ((int) $booking->poin_dipakai > 0) {
            User::whereIn('_id', Booking::bentukId($booking->user_id))
                ->first()?->increment('poin', (int) $booking->poin_dipakai);
        }

        return back()->with('success', 'Booking berhasil dibatalkan.' . ((int) $booking->poin_dipakai > 0 ? ' Poin yang dipakai sudah dikembalikan.' : ''));
    }
}