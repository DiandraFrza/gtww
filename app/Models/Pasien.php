<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    use HasFactory;

    protected $table = 'pasien';

    protected $fillable = [
        'id_mcu','paket','bagian','foto','nrm','ktp','nip','perusahaan','sebutan','nama','jk','tempat_lahir','tanggal_lahir','umur',
        'alamat','provinsi','kota','kecamatan','kelurahan','telp','hp','email',
        'pekerjaan','pendidikan','agama','istri','suami','ayah','ibu','kesimpulan_fitnes','saran_fitnes'
    ];
}
