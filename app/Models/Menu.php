<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Menu extends Model
{
    protected $connection = 'mongodb';

    protected $collection = 'minuman_makanan';

    protected $table = 'minuman_makanan';

    /**
     * Menu makanan & minuman (skema mengikuti database rental_ps).
     * gambar = path relatif dari public/ (mis. images/menu/nasi-goreng.jpg),
     * diisi lewat form edit admin; kosong = tampilkan ikon kategori.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'category',
        'price',
        'stock',
        'is_available',
        'description',
        'gambar',
    ];
}
