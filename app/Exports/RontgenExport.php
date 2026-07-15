<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Contracts\View\View;
use App\Models\Hasil_Mradio;
use App\Models\M_Radio;
use App\Models\Pendaftaran;

class RontgenExport implements FromView, WithTitle
{
    private $aidi;

    function __construct($aidi)
    {
        $this->aidi = $aidi;
    }

    public function title(): string
    {
        return 'Input Rontgen';
    }

    public function view(): View
    {
        $master = Hasil_Mradio::where('id_radio', 1)->get();
        $data = Pendaftaran::with(['hasilradio', 'hasilelektro.hasilRontgen','kesimpulanSaranRontgen'])->join('mcu', 'mcu.id', 'pendaftaran.id_mcu')->join('m_perujuk', 'mcu.id_perujuk', 'm_perujuk.id')->select('pendaftaran.id', 'norm', 'pasien', 'bagian', 'mcu.event as mcu', 'mcu.paket', 'usia', 'jk', 'tanggal', 'm_perujuk.nama as perujuk')->where('id_mcu', $this->aidi)->get();
        return view('exports.rontgen', [
            'pendaftaran' => $data,
            'master' => $master
        ]);
    }
}
