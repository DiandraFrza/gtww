<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Barang extends Model
{
    use HasFactory;

    protected $table = 'm_barang';

    protected $fillable = ['id_jenis','nama_jenis','kode','nama_barang', 'merk', 'spesifikasi','satuan_beli','konversi','satuan_pakai','harga_satuan','ppn','status','tanggal_update','user_update'];
}
