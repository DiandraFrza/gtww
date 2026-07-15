<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Perusahaan extends Model
{
    use HasFactory;

    protected $table = 'm_perusahaan';

    protected $fillable = ['logo','nama','alamat','kota','telp','email','website','direktur'];
}
