<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KoleksiMuseum extends Model
{
    use HasFactory;

    protected $table = 'koleksi_museums';

    protected $fillable = [
        'id_koleksi',
        'gambar',
        'nama_koleksi',
        'tahun',
        'kategori',
        'lokasi_penyimpanan',
        'asal_koleksi',
    ];
}
