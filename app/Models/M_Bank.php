<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Bank extends Model
{
    use HasFactory;

    protected $table = 'm_bank';

    protected $fillable = ['nama','status','tanggal_update','user_update'];
}
