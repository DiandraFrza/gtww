<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Jenis extends Model
{
    use HasFactory;

    protected $table = 'm_jenis';

    protected $fillable = ['nama','status','tanggal_update','user_update'];
}
