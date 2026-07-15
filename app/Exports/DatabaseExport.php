<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Pendaftaran;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class DatabaseExport implements FromView, WithTitle
{
    private $aidi;

    function __construct($aidi)
    {
        $this->aidi = $aidi;
    }

    public function title(): string
    {
        return 'Database';
    }

    public function view(): View
    {
        $data = Pendaftaran::join('mcu', 'mcu.id', 'pendaftaran.id_mcu')->join('m_perujuk', 'mcu.id_perujuk', 'm_perujuk.id')->select('pendaftaran.id','norm','pasien','bagian','mcu.event as mcu','mcu.paket','usia','jk','tanggal', 'm_perujuk.nama as perujuk','foto')->where('id_mcu', $this->aidi)->get();
        return view('exports.pendaftaranpasienmcu', [
            'pendaftaran' => $data
        ]);
    }
}
