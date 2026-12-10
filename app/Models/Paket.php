<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $fillable = [
        'nama',
        'harga',
        'jumlah_orang',
        'durasi',
        'softcopy',
        'cetak',
        'unggulan',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'unggulan' => 'boolean',
    ];
}
