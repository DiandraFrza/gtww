<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Hp_Elektro;

class Pemeriksaan extends Model
{
    use HasFactory;

    protected $table = 'pemeriksaan';

    protected $fillable = ['id_pendaftaran','id_layanan','jenis','layanan','tarif','sub'];

    function hasillab(){
        return $this->hasMany('App\Models\Hasil_Mlab', 'id_lab', 'id_layanan')->orderBy('nama_grup');
    }

    function hplab(){
        return $this->hasMany('App\Models\Hp_Lab', 'id_pemeriksaan')->join('hasil_mlab', 'id_hasil', 'hasil_mlab.id')->orderBy('nomor_urut', 'asc');
    }

    function hasilradio(){
        return $this->hasMany('App\Models\Hasil_Mradio', 'id_radio', 'id_layanan')->orderBy('nomor_urut');
    }

    function hpradio(){
        return $this->hasMany('App\Models\Hp_Radio', 'id_pemeriksaan')->join('hasil_mradio', 'id_hasil', 'hasil_mradio.id');
    }

    function hasilelektro(){
        return $this->hasMany('App\Models\Hasil_Melektro', 'id_elektro', 'id_layanan')->orderBy('nomor_urut');
    }

    function hpelektro(){
        return $this->hasMany(Hp_Elektro::class, 'id_pemeriksaan')->join('hasil_melektro', 'id_hasil', 'hasil_melektro.id');
    }

    function hasilfisik(){
        return $this->hasMany('App\Models\Hasil_Mfisik', 'id_fisik', 'id_layanan')->orderBy('nama_grup', 'asc')->orderBy('nomor_urut');
    }

    function hpfisik(){
        return $this->hasMany('App\Models\Hp_Fisik', 'id_pemeriksaan')->join('hasil_mfisik', 'id_hasil', 'hasil_mfisik.id')->orderBy('nomor_urut');
    }

    function hasilAnamnesa(){
        return $this->hasMany('App\Models\Hp_Fisik', 'id_pemeriksaan')->join('hasil_mfisik', 'id_hasil', 'hasil_mfisik.id')->where('id_fisik', 3);
    }

    function hasilFisikDokter(){
        return $this->hasMany('App\Models\Hp_Fisik', 'id_pemeriksaan')->join('hasil_mfisik', 'id_hasil', 'hasil_mfisik.id')->where('id_fisik', 1);
    }

    function hasilHematologi(){
        return $this->hasMany('App\Models\Hp_Lab', 'id_pemeriksaan')->join('hasil_mlab', 'id_hasil', 'hasil_mlab.id')->where('grup_hasil', 'like', 'Hematologi')->orderBy('id_hasil', 'asc');
    }

    function hasilUrine(){
        return $this->hasMany('App\Models\Hp_Lab', 'id_pemeriksaan')->join('hasil_mlab', 'id_hasil', 'hasil_mlab.id')->where('grup_hasil', 'like', 'urin lengkap')->orderBy('id_hasil', 'asc');
    }

    function hasilKimia(){
        return $this->hasMany('App\Models\Hp_Lab', 'id_pemeriksaan')->join('hasil_mlab', 'id_hasil', 'hasil_mlab.id')->where('nama_grup', 'like', 'lemak lengkap')
        ->orWhere('nama_grup', 'like', 'fungsi hati')
        ->orWhere('nama_grup', 'like', 'fungsi ginjal')
        ->orWhere('nama_grup', 'like', 'imune')
        ->orWhere('nama_grup', 'like', 'gula darah')
        ->orderBy('hp_lab.nama_hasil', 'asc');
    }

    function hasilFaeces(){
        return $this->hasMany('App\Models\Hp_Lab', 'id_pemeriksaan')->join('hasil_mlab', 'id_hasil', 'hasil_mlab.id')->where('grup_hasil', 'like', 'faeces lengkap')->orderBy('id_hasil', 'asc');
    }

    function hasilNarkoba(){
        return $this->hasMany('App\Models\Hp_Lab', 'id_pemeriksaan')->join('hasil_mlab', 'id_hasil', 'hasil_mlab.id')->where('grup_hasil', 'like', 'narkoba')->orderBy('id_hasil', 'asc');
    }

    function hasilEkg(){
        return $this->hasMany('App\Models\Hp_Elektro', 'id_pemeriksaan')->join('hasil_melektro', 'id_hasil', 'hasil_melektro.id')->orderBy('id_hasil', 'asc');
    }

    function hasilAudiometri(){
        return $this->hasMany('App\Models\Hp_Elektro', 'id_pemeriksaan')->join('hasil_melektro', 'id_hasil', 'hasil_melektro.id')->orderBy('id_hasil', 'asc');
    }

    function hasilRontgen(){
        return $this->hasMany('App\Models\Hp_Radio', 'id_pemeriksaan')->join('hasil_mradio', 'id_hasil', 'hasil_mradio.id')->orderBy('id_hasil', 'asc');
    }
}
