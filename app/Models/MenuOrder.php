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
     * Pembayaran dilakukan di kasir saat pesanan diambil.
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
    ];
}
