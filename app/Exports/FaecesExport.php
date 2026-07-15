<?php

namespace App\Exports;

use App\Models\Hasil_Mlab;
use App\Models\M_Lab;
use App\Models\Pendaftaran;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithTitle;

class FaecesExport implements FromView, WithTitle
{
    private $aidi;

    function __construct($aidi)
    {
        $this->aidi = $aidi;
    }

    public function title(): string
    {
        return 'Input Faeces';
    }

    public function view(): View
    {
        $faecas = M_Lab::where('nama', 'like', '%Faeces Lengkap%')->select('id')->first();
        $master = Hasil_Mlab::where('id_lab', $faecas->id)->select('nama_hasil')->get();
        $data = Pendaftaran::with(['hasillab','hasillab.hasilFaeces', 'kesimpulanSaranFaeces'])->join('mcu', 'mcu.id', 'pendaftaran.id_mcu')->join('m_perujuk', 'mcu.id_perujuk', 'm_perujuk.id')->select('pendaftaran.id','norm','pasien','bagian','mcu.event as mcu','mcu.paket','usia','jk','tanggal', 'm_perujuk.nama as perujuk')->where('id_mcu', $this->aidi)->get();
        // dd($data);
        // exit();
        return view('exports.faeces', [
            'pendaftaran' => $data,
            'master' => $master
        ]);
    }
}
