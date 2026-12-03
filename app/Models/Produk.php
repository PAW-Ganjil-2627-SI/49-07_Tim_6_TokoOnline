<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    public $timestamps = false;

    protected $fillable = [
        'nama_produk',
        'merek',
        'harga',
        'berat_gram',
        'panjang_cm',
        'lebar_cm',
        'tinggi_cm',
        'merek_id',
    ];
}
