<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Review extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'reviews';
    protected $collection = 'reviews';

    protected $fillable = [
        'booking_id',
        'user_id',
        'ps_unit_id',
        'rating',
        'komentar',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];
}
