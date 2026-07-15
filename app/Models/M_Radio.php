<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Radio extends Model
{
    use HasFactory;

    protected $table = 'm_radio';

    protected $fillable = ['nama','tarif','status','tanggal_update','user_update'];
}
