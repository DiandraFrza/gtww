<?php

namespace App\Exports;

use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Auth;
use DB;

class RekapPemeriksaanExport implements FromView
{

    private $bulan;
    private $tahun;
    private $jenis;

    function __construct($bln, $thn, $jns)
    {
        $this->bulan = $bln;
        $this->tahun = $thn;
        $this->jenis = $jns;
    }

    public function view(): View
    {
        return view('exports.rekappemeriksaan', [
            'header' => Pendaftaran::join('pemeriksaan', 'pendaftaran.id', 'pemeriksaan.id_pendaftaran')
                ->select('pendaftaran.tanggal', 'pemeriksaan.jenis', 'pemeriksaan.layanan', DB::raw('count(layanan) as jumlah'))
                ->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun)
                ->where('batal', '0')->where('pemeriksaan.jenis', $this->jenis)
                ->groupBy('pendaftaran.tanggal', 'pemeriksaan.layanan', 'pemeriksaan.jenis')->orderBy('pemeriksaan.layanan')->get(),
            'side' => Pendaftaran::join('pemeriksaan', 'pendaftaran.id', 'pemeriksaan.id_pendaftaran')
                ->select('pemeriksaan.jenis', 'pemeriksaan.layanan', DB::raw('count(layanan) as jumlah'))
                ->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun)
                ->where('batal', '0')->where('pemeriksaan.jenis', $this->jenis)
                ->groupBy('pemeriksaan.layanan', 'pemeriksaan.jenis')->orderBy('pemeriksaan.layanan')->get(),
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
            'jenis' => $this->jenis
        ]);
    }
}
