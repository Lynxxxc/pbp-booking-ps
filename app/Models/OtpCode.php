<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class OtpCode extends Model
{
    protected $connection = 'mongodb';

    protected $collection = 'otp_codes';

    protected $table = 'otp_codes';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'email',
        'code',
        'attempts',
        'expires_at_ts',
        'sent_at_ts',
    ];
}
