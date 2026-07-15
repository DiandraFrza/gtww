<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Hp_Lab;

class Hasil_Mlab extends Model
{
    use HasFactory;

    protected $table = 'hasil_mlab';

    protected $fillable = [
        'id_lab', 'nama_grup', 'nama_hasil', 'nomor_urut', 'metode', 'nilai_rujukan', 'jenis', 'kd', 'ld', 'sd',
        'min', 'max', 'rnr', 'np', 'lmin', 'lmax', 'pmin', 'pmax', 'normal','has_kesimpulan_saran'
    ];

    function hasilpenunjang(){
        return $this->hasMany(Hp_Lab::class, 'id');
    }
}
