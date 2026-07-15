<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hasil_Mfisik extends Model
{
    use HasFactory;

    protected $table = 'hasil_mfisik';

    protected $fillable = ['id_fisik','nama_grup','nama_hasil','nomor_urut','default_teks','cetak_tebal','has_kesimpulan_saran'];
}
