<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hasil_Mradio extends Model
{
    use HasFactory;

    protected $table = 'hasil_mradio';

    protected $fillable = ['id_radio','nama_hasil','nomor_urut','default_teks','has_kesimpulan_saran'];
}
