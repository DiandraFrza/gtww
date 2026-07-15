<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_JenisBarang extends Model
{
    use HasFactory;

    protected $table = 'm_jenisbarang';

    protected $fillable = ['nama_jenis', 'keterangan', 'status', 'tanggal_update', 'user_update'];
}
