<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hp_Fisik extends Model
{
    use HasFactory;

    protected $table = 'hp_fisik';

    protected $fillable = ['id_pemeriksaan','id_hasil','grup_hasil','nama_hasil','nilai_hasil'];
}
