<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Lab extends Model
{
    use HasFactory;

    protected $table = 'm_lab';

    protected $fillable = ['nama','tarif','status','tanggal_update','user_update', 'keterangan'];
}
