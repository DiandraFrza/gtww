<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Contracts\View\View;
use App\Models\Hasil_Mlab;
use App\Models\M_Lab;
use App\Models\Pendaftaran;

class KimiaExport implements FromView, WithTitle
{
    private $aidi;

    function __construct($aidi)
    {
        $this->aidi = $aidi;
    }

    public function title(): string
    {
        return 'Input Kimia';
    }

    public function view(): View
    {
        $mas = [];
        $kimia = M_Lab::where('nama', 'like', 'lemak lengkap')
            ->orWhere('nama', 'like', 'fungsi hati')
            ->orWhere('nama', 'like', 'fungsi ginjal')
            ->orWhere('nama', 'like', 'imune')
            ->orWhere('nama', 'like', 'gula darah')
            ->orderBy('nama', 'asc')->get('id');
        foreach ($kimia as $kim) {
            $m = Hasil_Mlab::where('id_lab', $kim->id)->get();
            array_push($mas, $m);
        }
        $data = Pendaftaran::with(['hasillabkimia', 'hasillabkimia.hasilKimia','kesimpulanSaranKimia'])->join('mcu', 'mcu.id', 'pendaftaran.id_mcu')->join('m_perujuk', 'mcu.id_perujuk', 'm_perujuk.id')->select('pendaftaran.id', 'norm', 'pasien', 'bagian', 'mcu.event as mcu', 'mcu.paket', 'usia', 'jk', 'tanggal', 'm_perujuk.nama as perujuk')->where('id_mcu', $this->aidi)->get();
        $master= [];
        foreach ($mas as $ma) {
            foreach ($ma as $inma) {
                $master[] = $inma;
            }
        }
        // dd($data);
        // exit();
        return view('exports.kimia', [
            'pendaftaran' => $data,
            'master' => $master
        ]);
    }
}
