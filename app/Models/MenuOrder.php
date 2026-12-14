<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class MenuOrder extends Model
{
    protected $connection = 'mongodb';

    protected $collection = 'menu_orders';

    protected $table = 'menu_orders';

    /**
     * Pesanan makanan/minuman dari pengguna.
     * status: pending (menunggu disiapkan pegawai) | done (selesai).
     * payment_method: tunai (kasir) | qris | e-wallet; payment_status: pending | paid.
     * checkout_id mengelompokkan item satu checkout keranjang.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'menu_id',
        'menu_name',
        'price',
        'qty',
        'total',
        'status',
        'payment_method',
        'payment_status',
        'checkout_id',
        'midtrans_order_id',
    ];
}
