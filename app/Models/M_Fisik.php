<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Fisik extends Model
{
    use HasFactory;

    protected $table = 'm_fisik';

    protected $fillable = ['nama','tarif','status','tanggal_update','user_update','keterangan'];

    function masterhasilfisik(){
        return $this->hasMany('App\Models\Hasil_Mfisik', 'id','id_fisik');
    }
}
