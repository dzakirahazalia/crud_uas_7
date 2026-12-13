<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempatKuliner extends Model
{
    protected $table = 'tempat_kuliner';

    protected $primaryKey = 'id_tempat';

    protected $fillable = [
        'gambar',
        'nama_tempat',
        'alamat',
        'jenis_makanan',
        'jam_operasional',
    ];
}