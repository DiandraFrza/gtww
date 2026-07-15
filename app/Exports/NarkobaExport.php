<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Contracts\View\View;
use App\Models\Hasil_Mlab;
use App\Models\M_Lab;
use App\Models\Pendaftaran;

class NarkobaExport implements FromView, WithTitle
{
    private $aidi;

    function __construct($aidi)
    {
        $this->aidi = $aidi;
    }

    public function title(): string
    {
        return 'Input Narkoba';
    }

    public function view(): View
    {
        $narkoba = M_Lab::where('nama', 'like', 'Narkoba')->first();
        $master = Hasil_Mlab::where('id_lab', $narkoba->id)->get();
        $data = Pendaftaran::with(['hasillab', 'hasillab.hasilNarkoba','kesimpulanSaranNarkoba'])->join('mcu', 'mcu.id', 'pendaftaran.id_mcu')->join('m_perujuk', 'mcu.id_perujuk', 'm_perujuk.id')->select('pendaftaran.id', 'norm', 'pasien', 'bagian', 'mcu.event as mcu', 'mcu.paket', 'usia', 'jk', 'tanggal', 'm_perujuk.nama as perujuk')->where('id_mcu', $this->aidi)->get();
        return view('exports.narkoba', [
            'pendaftaran' => $data,
            'master' => $master
        ]);
    }
}
