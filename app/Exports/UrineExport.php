<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Contracts\View\View;
use App\Models\Hasil_Mlab;
use App\Models\Pendaftaran;

class UrineExport implements FromView, WithTitle
{
    private $aidi;

    function __construct($aidi)
    {
        $this->aidi = $aidi;
    }

    public function title(): string
    {
        return 'Input Urine';
    }

    public function view(): View
    {
        $master = Hasil_Mlab::where('nama_grup', 'like', 'urin lengkap')->get();
        $data = Pendaftaran::with(['hasillab', 'hasillab.hasilUrine', 'kesimpulanSaranUrine'])->join('mcu', 'mcu.id', 'pendaftaran.id_mcu')->join('m_perujuk', 'mcu.id_perujuk', 'm_perujuk.id')->select('pendaftaran.id','norm','pasien','bagian','mcu.event as mcu','mcu.paket','usia','jk','tanggal', 'm_perujuk.nama as perujuk')->where('id_mcu', $this->aidi)->get();
        // dd($data);
        // exit();
        return view('exports.urine', [
            'pendaftaran' => $data,
            'master' => $master
        ]);
    }
}
