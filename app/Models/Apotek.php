<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apotek extends Model
{
    protected $fillable = [
        'harga_jual',
        'stok_jual',
        'kode_obat',
        'nama_obat',
        'kategori',
        'satuan',
        'golongan',
        'tanggal_kadaluarsa',
        'deskripsi',
        'status'
    ];

    protected $casts = [
        'tanggal_kadaluarsa' => 'date'
    ];
}
