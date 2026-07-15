<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class H_tarif_paket extends Model
{
    use HasFactory;

    protected $table = 'h_tarif_paket';

    protected $fillable = ['id_perujuk','id_pj','id_dokter_ekg','id_dokter_audiometri','id_dokter_laboratorium','id_dokter_anamnese','id_dokter_radiologi','id_dokter_elektromedis','nama_paket','tahun','event','tarif_total','diskon','tarif_akhir','tanggal_update','user_update','status'];

    public function detailtp(){
        return $this->hasMany(D_tarif_paket::class, 'id_head');
    }
}
