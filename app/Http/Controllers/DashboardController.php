<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Menu;
use App\Models\MenuOrder;
use App\Models\Payment;
use App\Models\PsUnit;
use App\Models\User;

class DashboardController extends Controller
{
    public function pengguna()
    {
        $user = auth()->user();

        $bookings = Booking::whereIn('user_id', Booking::bentukId($user->_id))
            ->orderByDesc('start_time')
            ->limit(5)
            ->get();

        $units = PsUnit::all()->keyBy(fn ($u) => (string) $u->_id);

        $payments = Payment::whereIn('booking_id', $bookings->map(fn ($b) => (string) $b->_id)->all())
            ->get()
            ->keyBy('booking_id');

        $pesananMakanan = MenuOrder::where('user_id', (string) $user->_id)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('dashboard.pengguna', [
            'user' => $user,
            'bookings' => $bookings,
            'units' => $units,
            'payments' => $payments,
            'pesananMakanan' => $pesananMakanan,
            'jumlahBooking' => Booking::whereIn('user_id', Booking::bentukId($user->_id))->count(),
        ]);
    }

    public function menu(Request $request)
    {
        // Koleksi minuman_makanan berisi beberapa data ganda (nama sama);
        // untuk tampilan pengguna cukup satu kartu per nama menu.
        $semuaMenu = Menu::orderBy('name')->get()->unique('name')->values();

        // Filter kategori: ?kategori=food | ?kategori=drink | (kosong = semua)
        $kategori = $request->query('kategori');
        if (! in_array($kategori, ['food', 'drink'], true)) {
            $kategori = null;
        }

        $menus = $kategori
            ? $semuaMenu->where('category', $kategori)->values()
            : $semuaMenu;

        return view('dashboard.menu', [
            'menus' => $menus,
            'kategori' => $kategori,
            'jumlah' => [
                'semua' => $semuaMenu->count(),
                'food' => $semuaMenu->where('category', 'food')->count(),
                'drink' => $semuaMenu->where('category', 'drink')->count(),
            ],
            'pesananSaya' => MenuOrder::where('user_id', (string) auth()->user()->_id)
                ->orderByDesc('created_at')
                ->limit(10)
                ->get(),
            'keranjang' => collect(session('keranjang_menu', []))
                ->map(function ($qty, $menuId) use ($semuaMenu) {
                    $menu = $semuaMenu->first(fn ($m) => (string) $m->_id === (string) $menuId)
                        ?? Menu::find($menuId);
                    if (! $menu) {
                        return null;
                    }

                    return (object) [
                        'menu' => $menu,
                        'qty' => (int) $qty,
                        'subtotal' => (int) $menu->price * (int) $qty,
                    ];
                })
                ->filter()
                ->values(),
        ]);
    }

    public function riwayatPoin()
    {
        $user = auth()->user();

        // Semua booking yang memberi poin atau memakai poin, terbaru dulu.
        $riwayat = Booking::whereIn('user_id', Booking::bentukId($user->_id))
            ->orderByDesc('start_time')
            ->get()
            ->filter(fn ($b) => (int) ($b->poin_didapat ?? 0) > 0 || (int) ($b->poin_dipakai ?? 0) > 0)
            ->values();

        $totalDidapat = $riwayat->sum(fn ($b) => (int) ($b->poin_didapat ?? 0));

        return view('dashboard.riwayat-poin', [
            'user' => $user,
            'riwayat' => $riwayat,
            'totalDidapat' => $totalDidapat,
        ]);
    }

    public function pegawai()
    {
        $units = PsUnit::orderBy('price_per_hour')->get();
        $usersById = User::all()->keyBy(fn ($u) => (string) $u->_id);
        $unitsById = $units->keyBy(fn ($u) => (string) $u->_id);

        $ringkas = fn ($b) => (object) [
            'nama' => $usersById->get((string) $b->user_id)->name ?? 'Pengguna',
            'unit' => $unitsById->get((string) $b->ps_unit_id)->name ?? 'Unit',
            'paket' => $b->start_time->diffInHours($b->end_time) . ' jam',
            'mulai' => $b->start_time,
            'selesai' => $b->end_time,
        ];

        return view('dashboard.pegawai', [
            'jumlahUnit' => $units->count(),
            'jumlahBooking' => Booking::count(),
            'refundDiminta' => Payment::where('refund_status', 'diminta')->count(),
            'stats' => [
                'berlangsung' => Booking::where('status', 'active')->count(),
                'selesaiHariIni' => Booking::where('status', 'done')
                    ->where('end_time', '>=', now()->startOfDay())
                    ->where('end_time', '<=', now()->endOfDay())
                    ->count(),
                'pending' => Booking::where('status', 'pending')->count(),
                'tersedia' => $units->where('status', 'available')->count(),
            ],
            'menunggu' => Booking::where('status', 'pending')
                ->orderBy('start_time')
                ->limit(5)
                ->get()
                ->map($ringkas),
            'berlangsungList' => Booking::where('status', 'active')
                ->orderBy('end_time')
                ->limit(5)
                ->get()
                ->map($ringkas),
            'units' => $units->map(fn ($u) => (object) [
                'nama' => $u->name,
                'status' => $u->status,
                'warna' => $this->warnaUnit($u),
            ]),
            'pesananMenu' => MenuOrder::where('status', 'pending')
                ->orderBy('created_at')
                ->limit(10)
                ->get()
                ->map(fn ($o) => (object) [
                    'id' => (string) $o->_id,
                    'nama' => $usersById->get((string) $o->user_id)->name ?? 'Pengguna',
                    'menu' => $o->menu_name,
                    'qty' => $o->qty,
                    'total' => $o->total,
                    'waktu' => $o->created_at,
                    'metode' => $o->payment_method ?? 'tunai',
                    'lunas' => ($o->payment_status ?? 'pending') === 'paid',
                ]),
        ]);
    }

    public function admin()
    {
        $units = PsUnit::orderBy('price_per_hour')->get();
        $usersById = User::all()->keyBy(fn ($u) => (string) $u->_id);
        $unitsById = $units->keyBy(fn ($u) => (string) $u->_id);

        $orders = Booking::orderByDesc('start_time')->limit(8)->get()
            ->map(function ($b) use ($usersById, $unitsById) {
                $penyewa = $usersById->get((string) $b->user_id);
                $unit = $unitsById->get((string) $b->ps_unit_id);

                return (object) [
                    'nama' => $penyewa->name ?? 'Pengguna',
                    // Skema users tidak punya nomor WA; tombol WhatsApp di view
                    // hanya tampil bila field ini terisi.
                    'wa' => $penyewa->no_hp ?? '',
                    'unit' => $unit->name ?? 'Unit',
                    'tanggal' => $b->start_time,
                    'paket' => $b->start_time->diffInHours($b->end_time) . ' jam',
                    'status' => $b->status,
                ];
            });

        return view('dashboard.admin', [
            'jumlahUnit' => $units->count(),
            'jumlahPengguna' => User::where('role', 'pengguna')->count(),
            'jumlahPegawai' => User::where('role', 'pegawai')->count(),
            'jumlahBooking' => Booking::count(),
            'jumlahPembayaran' => Payment::count(),
            'stats' => [
                'total' => Booking::count(),
                'pending' => Booking::where('status', 'pending')->count(),
                'active' => Booking::where('status', 'active')->count(),
                'revenue' => (int) Booking::where('status', 'done')
                    ->where('start_time', '>=', now()->startOfMonth())
                    ->sum('total_price'),
            ],
            'orders' => $orders,
            'units' => $units->map(fn ($u) => (object) [
                'nama' => $u->name,
                'status' => $u->status,
                'warna' => $this->warnaUnit($u),
            ]),
        ]);
    }

    private function warnaUnit(PsUnit $unit): string
    {
        return match ($unit->type) {
            'PS5' => '#ff2d87',
            'PS4' => '#2d7dff',
            default => '#8b9bb3',
        };
    }
}