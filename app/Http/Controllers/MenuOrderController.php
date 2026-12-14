<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MenuOrderController extends Controller
{
    private const CART_KEY = 'keranjang_menu';

    /** Tambah item ke keranjang (session), belum mengurangi stok. */
    public function tambahKeranjang(Request $request, Menu $menu)
    {
        $data = $request->validate(['qty' => ['required', 'integer', 'min:1']]);
        $cart = $request->session()->get(self::CART_KEY, []);
        $id = (string) $menu->_id;
        $cart[$id] = min((int) ($cart[$id] ?? 0) + $data['qty'], max((int) ($menu->stock ?? 0), 0));
        if ($cart[$id] <= 0) {
            unset($cart[$id]);
            return back()->withErrors(['qty' => 'Stok "' . $menu->name . '" habis.']);
        }
        $request->session()->put(self::CART_KEY, $cart);

        return back()->with('success', $menu->name . ' masuk keranjang.');
    }

    /** Ubah qty item keranjang; qty 0 = hapus. */
    public function ubahKeranjang(Request $request, Menu $menu)
    {
        $data = $request->validate(['qty' => ['required', 'integer', 'min:0']]);
        $cart = $request->session()->get(self::CART_KEY, []);
        $id = (string) $menu->_id;
        if ($data['qty'] <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id] = min($data['qty'], max((int) ($menu->stock ?? 0), 0));
        }
        $request->session()->put(self::CART_KEY, $cart);

        return back()->with('success', 'Keranjang diperbarui.')->with('buka_keranjang', true);
    }

    public function hapusKeranjang(Request $request, Menu $menu)
    {
        $cart = $request->session()->get(self::CART_KEY, []);
        unset($cart[(string) $menu->_id]);
        $request->session()->put(self::CART_KEY, $cart);

        return back()->with('success', 'Item dihapus dari keranjang.')->with('buka_keranjang', true);
    }

    /**
     * Checkout keranjang: validasi stok semua item, kurangi stok,
     * buat satu MenuOrder per item terkelompok checkout_id.
     * Metode: tunai (bayar di kasir) | qris | e-wallet.
     */
    public function checkout(Request $request)
    {
        $data = $request->validate([
            'payment_method' => ['required', 'in:tunai,qris,e-wallet'],
        ]);
        $cart = $request->session()->get(self::CART_KEY, []);
        if (empty($cart)) {
            return back()->withErrors(['keranjang' => 'Keranjang masih kosong.']);
        }

        $items = [];
        foreach ($cart as $menuId => $qty) {
            $menu = Menu::find($menuId);
            if (! $menu || ! ($menu->is_available ?? true) || (int) ($menu->stock ?? 0) < (int) $qty) {
                return back()->withErrors([
                    'keranjang' => 'Stok "' . ($menu->name ?? 'menu') . '" tidak cukup (sisa ' . (int) ($menu->stock ?? 0) . '). Perbarui keranjangmu.',
                ]);
            }
            $items[] = [$menu, (int) $qty];
        }

        $checkoutId = Str::lower(Str::random(16)); // pendek: order_id Midtrans maks 50 karakter
        $total = 0;
        foreach ($items as [$menu, $qty]) {
            $menu->decrement('stock', $qty);
            $menu->refresh();
            if ((int) $menu->stock <= 0) {
                $menu->update(['is_available' => false]);
            }
            $subtotal = (int) $menu->price * $qty;
            $total += $subtotal;
            MenuOrder::create([
                'user_id' => (string) $request->user()->_id,
                'menu_id' => (string) $menu->_id,
                'menu_name' => $menu->name,
                'price' => (int) $menu->price,
                'qty' => $qty,
                'total' => $subtotal,
                'status' => 'pending',
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'checkout_id' => $checkoutId,
                'midtrans_order_id' => null,
            ]);
        }

        $request->session()->forget(self::CART_KEY);

        if ($data['payment_method'] === 'tunai') {
            return back()->with('success', 'Pesanan diterima! Total Rp' . number_format($total, 0, ',', '.')
                . ' — bayar di kasir, pesananmu disiapkan pegawai.');
        }

        return back()
            ->with('success', 'Pesanan dibuat, total Rp' . number_format($total, 0, ',', '.') . '. Selesaikan pembayaranmu.')
            ->with('checkout_bayar', ['id' => $checkoutId, 'method' => $data['payment_method'], 'total' => $total]);
    }

    /** Ambil pesanan satu checkout milik pengguna; pastikan belum lunas. */
    private function checkoutOrders(Request $request, string $checkoutId)
    {
        $orders = MenuOrder::where('checkout_id', $checkoutId)
            ->where('user_id', (string) $request->user()->_id)
            ->get();
        abort_if($orders->isEmpty(), 404, 'Pesanan tidak ditemukan.');
        abort_if($orders->every(fn ($o) => ($o->payment_status ?? 'pending') === 'paid'), 422, 'Pesanan ini sudah lunas.');

        return $orders;
    }

    /** QRIS Core API acquirer ShopeePay untuk total checkout menu. */
    public function bayarQris(Request $request, string $checkout)
    {
        $orders = $this->checkoutOrders($request, $checkout);
        $amount = (int) $orders->sum('total');
        $orderId = 'SPM-' . $checkout . '-' . now()->timestamp;

        $apiUrl = config('services.midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        $response = Http::withBasicAuth(config('services.midtrans.server_key'), '')
            ->post($apiUrl . '/v2/charge', [
                'payment_type' => 'qris',
                'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $amount],
                'qris' => ['acquirer' => 'airpay shopee'],
                'item_details' => $orders->map(fn ($o) => [
                    'id' => (string) $o->menu_id,
                    'price' => (int) $o->price,
                    'quantity' => (int) $o->qty,
                    'name' => substr($o->menu_name, 0, 50),
                ])->values()->all(),
            ]);

        $qrUrl = collect($response->json('actions', []))
            ->firstWhere('name', 'generate-qr-code')['url'] ?? null;

        if (! $response->successful() || ! $qrUrl) {
            Log::warning('Midtrans QRIS menu gagal', ['status' => $response->status(), 'body' => $response->body()]);

            return response()->json(['error' => 'Gagal membuat QRIS, coba lagi sebentar lagi.'], 502);
        }

        MenuOrder::where('checkout_id', $checkout)->update(['midtrans_order_id' => $orderId]);

        return response()->json([
            'qr_url' => $qrUrl,
            'amount' => $amount,
            'status_url' => route('menu.checkout.status', $checkout),
        ]);
    }

    /** Snap khusus e-wallet (ShopeePay, DANA, OVO) untuk checkout menu. */
    public function bayarEwallet(Request $request, string $checkout)
    {
        $orders = $this->checkoutOrders($request, $checkout);
        $amount = (int) $orders->sum('total');
        $orderId = 'SPM-' . $checkout . '-' . now()->timestamp;
        $user = $request->user();

        $snapUrl = config('services.midtrans.is_production')
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';

        $response = Http::withBasicAuth(config('services.midtrans.server_key'), '')
            ->acceptJson()
            ->post($snapUrl . '/snap/v1/transactions', [
                'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $amount],
                'customer_details' => [
                    'first_name' => $user->name ?? 'Pengguna',
                    'email' => $user->email ?? null,
                    'phone' => $user->phone ?? null,
                ],
                'callbacks' => ['finish' => route('menu')],
                'enabled_payments' => ['shopeepay', 'dana', 'ovo'],
                'item_details' => $orders->map(fn ($o) => [
                    'id' => (string) $o->menu_id,
                    'price' => (int) $o->price,
                    'quantity' => (int) $o->qty,
                    'name' => substr($o->menu_name, 0, 50),
                ])->values()->all(),
            ]);

        if (! $response->successful() || ! $response->json('token')) {
            Log::warning('Midtrans Snap e-wallet menu gagal', ['status' => $response->status(), 'body' => $response->body()]);

            return response()->json(['error' => 'Gagal membuat pembayaran, coba lagi sebentar lagi.'], 502);
        }

        MenuOrder::where('checkout_id', $checkout)->update(['midtrans_order_id' => $orderId]);

        return response()->json(['token' => $response->json('token')]);
    }

    /**
     * User menutup pop-up pembayaran QRIS/e-wallet tanpa membayar:
     * batalkan checkout belum-lunas itu, kembalikan stok, hapus pesanan
     * (supaya tidak menggantung di pegawai), dan item kembali ke keranjang.
     * Sebelum membatalkan, cek status transaksi ke Midtrans dan minta
     * pembatalan transaksi supaya QR/token lama tidak bisa dibayar lagi.
     * Bila ternyata sudah settlement, pesanan ditandai lunas, tidak dibatalkan.
     */
    public function batalCheckout(Request $request, string $checkout)
    {
        $orders = MenuOrder::where('checkout_id', $checkout)
            ->where('user_id', (string) $request->user()->_id)
            ->get();
        abort_if($orders->isEmpty(), 404, 'Pesanan tidak ditemukan.');

        if ($orders->every(fn ($o) => ($o->payment_status ?? 'pending') === 'paid')) {
            return response()->json(['paid' => true]);
        }
        // Tunai / pesanan yang sudah diserahkan pegawai tidak dibatalkan di sini.
        abort_if($orders->contains(fn ($o) => ($o->payment_method ?? 'tunai') === 'tunai' || $o->status === 'done'), 422, 'Pesanan ini tidak bisa dibatalkan.');

        $orderId = $orders->first()->midtrans_order_id ?? null;
        if ($orderId) {
            $apiUrl = config('services.midtrans.is_production')
                ? 'https://api.midtrans.com'
                : 'https://api.sandbox.midtrans.com';
            $cek = Http::withBasicAuth(config('services.midtrans.server_key'), '')
                ->acceptJson()
                ->get($apiUrl . '/v2/' . $orderId . '/status');
            $statusTx = (string) $cek->json('transaction_status', '');
            if (in_array($statusTx, ['settlement', 'capture'], true)) {
                MenuOrder::where('checkout_id', $checkout)->update(['payment_status' => 'paid']);
                return response()->json(['paid' => true]);
            }
            // Invalide QR/token lama; gagal pun tidak apa-apa (mis. sudah expire).
            Http::withBasicAuth(config('services.midtrans.server_key'), '')
                ->acceptJson()
                ->post($apiUrl . '/v2/' . $orderId . '/cancel');
            // Cek ulang: siapa tahu settlement masuk tepat saat pembatalan.
            $cekUlang = Http::withBasicAuth(config('services.midtrans.server_key'), '')
                ->acceptJson()
                ->get($apiUrl . '/v2/' . $orderId . '/status');
            if (in_array((string) $cekUlang->json('transaction_status', ''), ['settlement', 'capture'], true)) {
                MenuOrder::where('checkout_id', $checkout)->update(['payment_status' => 'paid']);
                return response()->json(['paid' => true]);
            }
        }

        $cart = $request->session()->get(self::CART_KEY, []);
        foreach ($orders as $order) {
            $menu = Menu::find($order->menu_id);
            if ($menu) {
                $menu->increment('stock', (int) $order->qty);
                $menu->refresh();
                if ((int) $menu->stock > 0) {
                    $menu->update(['is_available' => true]);
                }
                $id = (string) $menu->_id;
                $cart[$id] = min((int) ($cart[$id] ?? 0) + (int) $order->qty, max((int) $menu->stock, 0));
            }
            $order->delete();
        }
        $request->session()->put(self::CART_KEY, $cart);
        $request->session()->flash('success', 'Pembayaran dibatalkan. Item kembali ke keranjangmu.');
        $request->session()->flash('buka_keranjang', true);

        return response()->json(['ok' => true, 'paid' => false]);
    }

    public function statusCheckout(Request $request, string $checkout)
    {
        $orders = MenuOrder::where('checkout_id', $checkout)
            ->where('user_id', (string) $request->user()->_id)
            ->get();
        abort_if($orders->isEmpty(), 404);

        return response()->json([
            'paid' => $orders->every(fn ($o) => ($o->payment_status ?? 'pending') === 'paid'),
        ]);
    }

    /**
     * Jalur lama: beli langsung satu item, bayar di kasir.
     * Dipertahankan untuk kompatibilitas; tampilan memakai keranjang.
     */
    public function store(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1'],
        ]);
        $qty = $data['qty'];
        $stok = (int) ($menu->stock ?? 0);

        if (! ($menu->is_available ?? true) || $stok < $qty) {
            return back()->withErrors([
                'qty' => 'Stok "' . $menu->name . '" tidak cukup (sisa ' . $stok . ').',
            ]);
        }

        $menu->decrement('stock', $qty);
        $menu->refresh();
        if ((int) $menu->stock <= 0) {
            $menu->update(['is_available' => false]);
        }

        $total = (int) $menu->price * $qty;

        MenuOrder::create([
            'user_id' => (string) $request->user()->_id,
            'menu_id' => (string) $menu->_id,
            'menu_name' => $menu->name,
            'price' => (int) $menu->price,
            'qty' => $qty,
            'total' => $total,
            'status' => 'pending',
            'payment_method' => 'tunai',
            'payment_status' => 'pending',
        ]);

        return back()->with('success', 'Pesanan ' . $menu->name . ' x' . $qty
            . ' diterima! Total Rp' . number_format($total, 0, ',', '.')
            . ' — bayar di kasir, pesananmu disiapkan pegawai.');
    }

    /**
     * Pegawai menandai pesanan makanan sudah selesai/diserahkan.
     */
    public function done(MenuOrder $order)
    {
        $order->update(['status' => 'done']);

        return back()->with('success', 'Pesanan ' . $order->menu_name . ' x' . $order->qty . ' ditandai selesai.');
    }
}
