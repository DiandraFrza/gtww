<?php

namespace App\Exports;

use App\Models\Hasil_Mfisik;
use App\Models\M_Fisik;
use App\Models\Pendaftaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Contracts\View\View;

class FisikDokterExport implements FromView, WithTitle
{
    private $aidi;

    function __construct($aidi)
    {
        $this->aidi = $aidi;
    }

    public function title(): string
    {
        return 'Fisik Dokter';
    }

    public function view(): View
    {
        // $fisik = M_Fisik::where('nama', 'like', '%PEMERIKSAAN FISIK%')->select('id')->first();
        $masterfisik = Hasil_Mfisik::where('nama_grup', 'not like', '%Anamese%')->get();
        $data = Pendaftaran::with(['pemeriksaanfisik','pemeriksaanfisik.hasilFisikDokter', 'kesimpulanSaranFisikDokter'])->join('mcu', 'mcu.id', 'pendaftaran.id_mcu')->join('m_perujuk', 'mcu.id_perujuk', 'm_perujuk.id')->select('pendaftaran.id','norm','pasien','bagian','mcu.event as mcu','mcu.paket','usia','jk','tanggal', 'm_perujuk.nama as perujuk')->where('id_mcu', $this->aidi)->get();
        // dd($data[0]->pemeriksaanfisik[0]->hasilFisikDokter);
        // exit();
        return view('exports.fisikdokter', [
            'pendaftaran' => $data,
            'masterfisik' => $masterfisik
        ]);
    }
}
