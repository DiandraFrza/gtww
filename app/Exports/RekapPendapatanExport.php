<?php

namespace App\Exports;

use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Auth;
use DB;

class RekapPendapatanExport implements FromView
{

    private $bulan;
    private $tahun;
    private $jto;

    function __construct($bln, $thn)
    {
        $this->bulan = $bln;
        $this->tahun = $thn;
    }

    public function view(): View
    {
        return view('exports.rekappendapatan', [
            'header' => Pendaftaran::with('perujuk')->join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')
                ->select('pendaftaran.tanggal', DB::raw('sum(pendaftaran.total) as total'), DB::raw('count(pendaftaran.tanggal) as totalpasien'), 'id_perujuk')
                ->whereMonth('pendaftaran.tanggal', $this->bulan)->whereYear('pendaftaran.tanggal', $this->tahun)
                ->where('batal', '0')
                ->groupBy('tanggal', 'id_perujuk')->orderBy('id_perujuk')->get(),
            'side' => Pendaftaran::with('perujuk')->join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')
                ->select(DB::raw('sum(pendaftaran.total) as total'), 'id_perujuk')
                ->whereMonth('pendaftaran.tanggal', $this->bulan)->whereYear('pendaftaran.tanggal', $this->tahun)
                ->where('batal', '0')
                ->groupBy('id_perujuk')->orderBy('id_perujuk')->get(),
            'pasien' => Pendaftaran::select(DB::raw('count(tanggal) as totalpasien'), 'tanggal')
                ->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun)
                ->where('batal', '0')
                ->groupBy('tanggal')->get(),
            'bulan' => $this->bulan,
            'tahun' => $this->tahun
        ]);
    }
}
