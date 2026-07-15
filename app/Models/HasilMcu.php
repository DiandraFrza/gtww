<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilMcu extends Model
{
    use HasFactory;

    protected $table = 'hasil_mcu';

    protected $fillable = ['id_mcu','no_lab','jenis_layanan','kesimpulan','saran'];
}
