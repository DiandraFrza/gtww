<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hp_Elektro extends Model
{
    use HasFactory;

    protected $table = 'hp_elektro';

    protected $fillable = ['id_pemeriksaan','id_hasil','nama_hasil','nilai_hasil'];
}
