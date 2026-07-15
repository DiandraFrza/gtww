<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hasil_Melektro extends Model
{
    use HasFactory;

    protected $table = 'hasil_melektro';

    protected $fillable = ['id_elektro','nama_hasil','nomor_urut','default_teks','has_kesimpulan_saran'];
}
