<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hp_Lab extends Model
{
    use HasFactory;

    protected $table = 'hp_lab';

    protected $fillable = ['id_pemeriksaan','id_hasil','grup_hasil','nama_hasil','nilai_rujukan','nilai_hasil','metode'];

    function pemeriksaan(){
        return $this->belongsTo('App\Models\Pemeriksaan', 'id_pemeriksaan','id');
    }

    function keterangan(){
        return $this->belongsTo('App\Models\Hasil_Mlab', 'id_hasil','id');
    }
}
