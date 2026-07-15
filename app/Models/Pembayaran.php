<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = ['id_pendaftaran','kwitansi','tanggal_bayar','jenis_bayar','bank','referensi','nilai'];
}
