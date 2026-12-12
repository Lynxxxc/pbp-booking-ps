<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Absensi extends Model
{
    protected $connection = 'mongodb';

    protected $collection = 'absensi';

    protected $fillable = [
        'user_id',
        'nama',
        'tanggal',
        'jam_masuk',
        'jam_keluar',
    ];

    protected function casts(): array
    {
        return [
            'jam_masuk' => 'datetime',
            'jam_keluar' => 'datetime',
        ];
    }
}