<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mcu extends Model
{
    use HasFactory;

    protected $table = 'mcu';

    protected $fillable = ['kota','id_perujuk', 'dokter_pj', 'dokter_anamnese', 'dokter_laboratorium', 'dokter_radiologi', 'dokter_elektromedis', 'dokter_ekg', 'dokter_audiometri', 'event', 'tahun', 'jumlah_peserta', 'printed_by', 'validation', 'qc'];

    function printed_by(){
        return $this->hasOne('App\Models\M_Karyawan', 'id','printed_by')->select('m_karyawan.nama');
    }

    function validation(){
        return $this->hasOne('App\Models\M_Karyawan', 'id','validation')->select('m_karyawan.nama');
    }

    function qc(){
        return $this->hasOne('App\Models\M_Karyawan', 'id','qc')->select('m_karyawan.nama');
    }
}
