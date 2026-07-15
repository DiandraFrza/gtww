<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Karyawan extends Model
{
    use HasFactory;

    protected $table= 'm_karyawan';

    protected $fillable = ['id_unit', 'nama_unit', 'sip','nip','nik','nama','alamat','telp','email','jabatan','status','tanggal_update','user_update'];
}
