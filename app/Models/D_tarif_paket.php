<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class D_tarif_paket extends Model
{
    use HasFactory;

    protected $table = 'd_tarif_paket';

    protected $fillable = ['id_head','id_layanan','jenis_layanan','nama_layanan','tarif'];

    public function headtp(){
        return $this->hasOne(H_tarif_paket::class, 'id');
    }

    public function hasil_lab(){
        return $this->hasMany(Hasil_Mlab::class, 'id_lab', 'id_layanan');
    }
}
