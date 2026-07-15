<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Unit extends Model
{
    use HasFactory;

    protected $table = 'm_unit';

    protected $fillable = ['id','kode','nama_unit','last_update','user_update','status'];
}