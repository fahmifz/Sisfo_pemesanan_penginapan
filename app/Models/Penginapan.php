<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Penginapan extends Model
{
    protected $table = 'penginapan';

    protected $fillable = [
        'nama_penginapan',
        'alamat',
        'jenis',
        'harga_per_malam',
        'jumlah_kamar',
        'fasilitas',
        'status'
    ];
}