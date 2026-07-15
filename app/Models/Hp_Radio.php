<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hp_Radio extends Model
{
    use HasFactory;

    protected $table = 'hp_radio';

    protected $fillable = ['id_pemeriksaan','id_hasil','nama_hasil','nilai_hasil'];
}
