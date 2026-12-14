<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\MenuOrder;
use App\Models\Payment;
use App\Models\PsUnit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AdminPembayaranController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->query('jenis');
        if (! in_array($jenis, ['booking', 'menu'], true)) {
            $jenis = null;
        }
        $status = $request->query('status');
        if (! in_array($status, ['lunas', 'belum', 'refund'], true)) {
            $status = null;
        }

        $users = User::all()->keyBy(fn ($u) => (string) $u->_id);
        $units = PsUnit::all()->keyBy(fn ($u) => (string) $u->_id);
        $bookings = Booking::all()->keyBy(fn ($b) => (string) $b->_id);

        $baris = collect();

        foreach (Payment::all() as $p) {
            $booking = $bookings->get((string) $p->booking_id);
            $penyewa = $booking ? $users->get((string) $booking->user_id) : null;
            $unit = $booking ? $units->get((string) $booking->ps_unit_id) : null;
            $durasi = $booking ? $booking->start_time->diffInHours($booking->end_time) : null;

            $baris->push((object) [
                'jenis' => 'booking',
                'tanggal' => $p->paid_at ?? $p->created_at,
                'nama' => $penyewa->name ?? 'Pengguna',
                'keterangan' => 'Booking ' . ($unit->name ?? 'Unit') . ($durasi ? ' (' . $durasi . ' jam)' : ''),
                'metode' => $this->labelMetode($p->method),
                'nominal' => (int) $p->amount,
                'status' => $p->status === 'paid' ? 'lunas' : ($p->status === 'refunded' ? 'refund' : 'belum'),
            ]);
        }

        // Pesanan menu satu checkout digabung jadi satu baris pembayaran.
        $grupMenu = MenuOrder::all()->groupBy(fn ($o) => $o->checkout_id ?: 'lama-' . (string) $o->_id);
        foreach ($grupMenu as $items) {
            $pertama = $items->first();
            $pembeli = $users->get((string) $pertama->user_id);
            $daftarItem = $items->map(fn ($o) => $o->menu_name . ' x' . $o->qty)->implode(', ');

            $baris->push((object) [
                'jenis' => 'menu',
                'tanggal' => $items->max('created_at'),
                'nama' => $pembeli->name ?? 'Pengguna',
                'keterangan' => 'Menu: ' . $daftarItem,
                'metode' => $this->labelMetode($pertama->payment_method ?? 'tunai'),
                'nominal' => (int) $items->sum('total'),
                'status' => ($pertama->payment_status ?? 'pending') === 'paid' ? 'lunas' : 'belum',
            ]);
        }

        $baris = $baris->sortByDesc(fn ($b) => $b->tanggal?->timestamp ?? 0)->values();

        $awalBulan = now()->startOfMonth();
        $ringkasan = [
            'total_lunas_bulan_ini' => (int) $baris
                ->filter(fn ($b) => $b->status === 'lunas' && $b->tanggal && $b->tanggal->gte($awalBulan))
                ->sum('nominal'),
            'transaksi_lunas' => $baris->where('status', 'lunas')->count(),
            'belum_bayar' => $baris->where('status', 'belum')->count(),
            'total' => $baris->count(),
            'booking' => $baris->where('jenis', 'booking')->count(),
            'menu' => $baris->where('jenis', 'menu')->count(),
        ];

        $tampil = $baris
            ->when($jenis, fn ($c) => $c->where('jenis', $jenis))
            ->when($status, fn ($c) => $c->where('status', $status))
            ->values();

        return view('admin.pembayaran.index', [
            'baris' => $tampil,
            'ringkasan' => $ringkasan,
            'jenis' => $jenis,
            'status' => $status,
        ]);
    }

    private function labelMetode(?string $metode): string
    {
        return match (strtolower((string) $metode)) {
            'cash', 'tunai' => 'Tunai',
            'qris' => 'QRIS',
            'e-wallet', 'ewallet' => 'E-Wallet',
            'bank_transfer' => 'Transfer Bank / VA',
            'credit_card' => 'Kartu Kredit',
            'cstore' => 'Minimarket',
            default => $metode ? ucwords(str_replace('_', ' ', $metode)) : 'Tunai',
        };
    }
}
