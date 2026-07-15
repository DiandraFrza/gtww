<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Vendor extends Model
{
    use HasFactory;

    protected $table = 'm_vendor';

    protected $fillable = ['kode', 'nama_vendor', 'npwp', 'alamat', 'no_telp', 'email', 'website', 'nomor_kontrak', 'jenis_kontrak', 'nama_pic', 'telp_pic', 'email_pic', 'status', 'tanggal_update', 'user_update'];
}
