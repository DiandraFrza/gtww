<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Perujuk extends Model
{
    use HasFactory;

    protected $table = 'm_perujuk';

    protected $fillable = [
        'id_jenis', 'nama', 'pic', 'telp', 'email', 'alamat', 'keterangan', 'marketing', 'persen_umum', 'persen_khusus', 'persen_marketing', 'status', 'tanggal_update', 'user_update'
    ];
}
