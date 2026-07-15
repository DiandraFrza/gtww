<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';

    protected $fillable = [
        'id_mcu','foto','paket','noreg', 'tanggal', 'norm', 'pasien', 'bagian','jk', 'tanggal_lahir', 'usia', 'telp', 'alamat', 'id_perujuk', 'subtotal',
        'diskon', 'total', 'bayar', 'sisa', 'status', 'batal','catatan','user','waktu_pendaftaran'
    ];

    function kesimpulanSaranHematologi(){
        return $this->hasOne('App\Models\HasilMcu', 'no_lab','norm')->where('jenis_layanan', 'hematologi');
    }

    function kesimpulanSaranAnamnesa(){
        return $this->hasOne('App\Models\HasilMcu', 'no_lab','norm')->where('jenis_layanan', 'anamnesa');
    }

    function kesimpulanSaranAudiometri(){
        return $this->hasOne('App\Models\HasilMcu', 'no_lab','norm')->where('jenis_layanan', 'audiometri');
    }

    function kesimpulanSaranEkg(){
        return $this->hasOne('App\Models\HasilMcu', 'no_lab','norm')->where('jenis_layanan', 'ekg');
    }

    function kesimpulanSaranFaeces(){
        return $this->hasOne('App\Models\HasilMcu', 'no_lab','norm')->where('jenis_layanan', 'faeces');
    }

    function kesimpulanSaranFisikDokter(){
        return $this->hasOne('App\Models\HasilMcu', 'no_lab','norm')->where('jenis_layanan', 'fisik dokter');
    }

    function kesimpulanSaranKimia(){
        return $this->hasOne('App\Models\HasilMcu', 'no_lab','norm')->where('jenis_layanan', 'kimia');
    }

    function kesimpulanSaranNarkoba(){
        return $this->hasOne('App\Models\HasilMcu', 'no_lab','norm')->where('jenis_layanan', 'narkoba');
    }

    function kesimpulanSaranRontgen(){
        return $this->hasOne('App\Models\HasilMcu', 'no_lab','norm')->where('jenis_layanan', 'rontgen');
    }

    function kesimpulanSaranUrine(){
        return $this->hasOne('App\Models\HasilMcu', 'no_lab','norm')->where('jenis_layanan', 'urine');
    }

    function pemeriksaan()
    {
        return $this->hasMany('App\Models\Pemeriksaan', 'id_pendaftaran');
    }

    function pemeriksaan_mcu()
    {
        $ids = ['Laboratorium','Radiologi','Elektromedis','Fisik'];
        return $this->hasMany('App\Models\Pemeriksaan', 'id_pendaftaran')->whereIn('jenis', $ids);
    }

    function pemeriksaanfisik(){
        return $this->hasMany('App\Models\Pemeriksaan', 'id_pendaftaran')->where('jenis', 'Fisik');
    }

    function orderPemeriksaan()
    {
        return $this->hasMany('App\Models\Pemeriksaan', 'id_pendaftaran')->orderBy('jenis');
    }

    function pembayaran()
    {
        return $this->hasMany('App\Models\Pembayaran', 'id_pendaftaran');
    }

    function total_bayar()
    {
        return $this->hasMany('App\Models\Pembayaran', 'id_pendaftaran')->select(DB::raw('SUM(nilai) as bayar'));
    }

    function perujuk()
    {
        return $this->hasMany('App\Models\M_Perujuk', 'id', 'id_perujuk');
    }

    function hasillab()
    {
        return $this->hasMany('App\Models\Pemeriksaan', 'id_pendaftaran')->join('m_lab', 'pemeriksaan.id_layanan', 'm_lab.id')
            ->select('pemeriksaan.*', 'm_lab.keterangan as keterangan')
            ->where('jenis', 'Laboratorium');
    }

    function hasil_narkoba()
    {
        return $this->hasMany('App\Models\Pemeriksaan', 'id_pendaftaran')->join('m_lab', 'pemeriksaan.id_layanan', 'm_lab.id')
            ->select('pemeriksaan.*', 'm_lab.keterangan as keterangan')
            ->where('jenis', 'Laboratorium')->where('pemeriksaan.layanan', 'like', '%narkoba%');
    }

    function hasillabkimia()
    {
        return $this->hasMany('App\Models\Pemeriksaan', 'id_pendaftaran')->join('m_lab', 'pemeriksaan.id_layanan', 'm_lab.id')
            ->select('pemeriksaan.*', 'm_lab.keterangan as keterangan')
            ->where('jenis', 'Laboratorium')->where('layanan', 'like', 'lemak lengkap')
            ->orWhere('layanan', 'like', 'fungsi hati')
            ->orWhere('layanan', 'like', 'fungsi ginjal')
            ->orWhere('layanan', 'like', 'imune')
            ->orWhere('layanan', 'like', 'gula darah')->orderBy('layanan', 'asc');
    }

    function antigen()
    {
        return $this->hasMany('App\Models\Pemeriksaan', 'id_pendaftaran')->join('m_lab', 'pemeriksaan.id_layanan', 'm_lab.id')
            ->select('pemeriksaan.*', 'm_lab.keterangan as keterangan')
            ->where('jenis', 'Laboratorium')->where('layanan', 'LIKE', '%antigen%');
    }

    function pcr()
    {
        return $this->hasMany('App\Models\Pemeriksaan', 'id_pendaftaran')->join('m_lab', 'pemeriksaan.id_layanan', 'm_lab.id')
            ->select('pemeriksaan.*', 'm_lab.keterangan as keterangan')
            ->where('jenis', 'Laboratorium')->where('layanan', 'LIKE', '%pcr%');
    }

    function hasilradio()
    {
        return $this->hasMany('App\Models\Pemeriksaan', 'id_pendaftaran')->join('m_radio', 'm_radio.id', 'pemeriksaan.id_layanan')->select('pemeriksaan.*', 'm_radio.keterangan')->where('jenis', 'Radiologi');
    }

    function hasilelektro()
    {
        return $this->hasMany('App\Models\Pemeriksaan', 'id_pendaftaran')->join('m_elektro', 'm_elektro.id', 'pemeriksaan.id_layanan')
        ->leftJoin('m_dokter', 'm_elektro.dokter', 'm_dokter.id')
        ->select('pemeriksaan.*', 'm_elektro.keterangan', 'm_dokter.nama_dokter', 'm_dokter.ttd')->where('jenis', 'Elektromedis');
    }

    function hasilfisik()
    {
        return $this->hasMany('App\Models\Pemeriksaan', 'id_pendaftaran')->join('m_fisik', 'm_fisik.id', 'pemeriksaan.id_layanan')->select('pemeriksaan.*', 'm_fisik.keterangan')->where('jenis', 'Fisik');
    }
}
