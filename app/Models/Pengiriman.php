<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    protected $table = 'pengiriman';

    protected $fillable = [
        'kurir',
        'layanan',
        'zona',
        'status',
    ];

    public $timestamps = false;
}
