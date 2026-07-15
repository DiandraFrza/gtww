<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KesimpulanHasil extends Model
{
    use HasFactory;

    protected $table = 'kesimpulan_saran_hasil';

    protected $fillable = ['id_mcu','no_lab','nama_hasil','kesimpulan','saran'];
}
