<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokter_pj extends Model
{
    use HasFactory;

    protected $table = 'dokter_pj';

    protected $fillable = ['id_karyawan','nama','jabatan','sip','ttd'];
}
