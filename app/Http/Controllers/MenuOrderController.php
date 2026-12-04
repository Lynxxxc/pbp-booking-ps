<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuOrder;
use Illuminate\Http\Request;

class MenuOrderController extends Controller
{
    /**
     * Pengguna membeli makanan/minuman: stok berkurang,
     * pesanan masuk ke daftar pegawai (bayar di kasir).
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
