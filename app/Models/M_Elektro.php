<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Elektro extends Model
{
    use HasFactory;

    protected $table = 'm_elektro';

    protected $fillable = ['nama','tarif','status','tanggal_update','user_update','keterangan'];

    function data_dokter(){
        return $this->hasOne('App\Models\M_Dokter', 'id', 'dokter');
    }
}
