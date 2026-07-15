<?php

namespace App\Exports;

use App\Models\Hasil_Mfisik;
use App\Models\KesimpulanHasil;
use App\Models\M_Fisik;
use App\Models\Pendaftaran;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithTitle;

class AnamnesaExport implements FromView, WithTitle
{
    private $aidi;

    function __construct($aidi)
    {
        $this->aidi = $aidi;
    }

    public function title(): string
    {
        return 'Anamnesa';
    }

    public function view(): View
    {
        $masteranamnesa = Hasil_Mfisik::where('nama_grup', 'like', '%Anamese%')->select('nama_hasil','has_kesimpulan_saran')->get();
        $data = Pendaftaran::with(['pemeriksaanfisik', 'pemeriksaanfisik.hasilAnamnesa', 'kesimpulanSaranAnamnesa'])->join('mcu', 'mcu.id', 'pendaftaran.id_mcu')->join('m_perujuk', 'mcu.id_perujuk', 'm_perujuk.id')->select('pendaftaran.id', 'norm', 'pasien', 'bagian', 'mcu.event as mcu', 'mcu.paket', 'usia', 'jk', 'tanggal', 'm_perujuk.nama as perujuk')->where('id_mcu', $this->aidi)->get();
        // $kesimpulan = KesimpulanHasil::where('id_mcu', $this->aidi)->get();
        // dd($data);
        // exit();
        return view('exports.anamnesa', [
            'pendaftaran' => $data,
            'masteranamnesa' => $masteranamnesa,
            // 'kesimpulan' => $kesimpulan
        ]);
    }
}
