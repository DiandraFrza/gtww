<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Dokter extends Model
{
    use HasFactory;

    protected $table = 'm_dokter';

    protected $fillable = ['nama_dokter','jenis_dokter','ttd'];
}
