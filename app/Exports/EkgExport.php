<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Contracts\View\View;
use App\Models\Hasil_Melektro;
use App\Models\M_Elektro;
use App\Models\Pendaftaran;

class EkgExport implements FromView, WithTitle
{
    private $aidi;

    function __construct($aidi)
    {
        $this->aidi = $aidi;
    }

    public function title(): string
    {
        return 'Input EKG';
    }

    public function view(): View
    {
        $ekg = M_Elektro::where('nama', 'like', 'ekg')->first();
        $master = Hasil_Melektro::where('id_elektro', $ekg->id)->get();
        $data = Pendaftaran::with(['hasilelektro', 'hasilelektro.hasilEkg', 'kesimpulanSaranEkg'])->join('mcu', 'mcu.id', 'pendaftaran.id_mcu')->join('m_perujuk', 'mcu.id_perujuk', 'm_perujuk.id')->select('pendaftaran.id', 'norm', 'pasien', 'bagian', 'mcu.event as mcu', 'mcu.paket', 'usia', 'jk', 'tanggal', 'm_perujuk.nama as perujuk')->where('id_mcu', $this->aidi)->get();
        return view('exports.ekg', [
            'pendaftaran' => $data,
            'master' => $master
        ]);
    }
}
