<?php

namespace App\Exports;

use App\Models\Pendaftaran;
use App\Models\Hasil_Mfisik;
use App\Models\Hasil_Mlab;
use App\Models\Hasil_Melektro;
use App\Models\Hasil_Mradio;
use App\Models\KesimpulanHasil;
use App\Models\M_Lab;
use App\Models\M_Elektro;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithTitle;

class KesimpulanSaranExport implements FromView, WithTitle
{
    private $aidi;

    function __construct($aidi)
    {
        $this->aidi = $aidi;
    }
    
    public function title(): string
    {
        return 'Kesimpulan Saran';
    }

    public function view(): View
    {
        $ma = Hasil_Mfisik::where('nama_grup', 'like', '%Anamese%')->select('nama_hasil','has_kesimpulan_saran')->get();
        $mf = Hasil_Mfisik::where('nama_grup', 'not like', '%Anamese%')->get();
        $mhema = Hasil_Mlab::where('nama_grup', 'like', 'hematologi')->get();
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
        $mk= [];
        foreach ($mas as $masz) {
            foreach ($masz as $inma) {
                $mk[] = $inma;
            }
        }
        $mu = Hasil_Mlab::where('nama_grup', 'like', 'urin lengkap')->get();
        $faecas = M_Lab::where('nama', 'like', '%Faeces Lengkap%')->select('id')->first();
        $mfa = Hasil_Mlab::where('id_lab', $faecas->id)->select('nama_hasil')->get();
        $narkoba = M_Lab::where('nama', 'like', 'Narkoba')->first();
        $mn = Hasil_Mlab::where('id_lab', $narkoba->id)->get();
        $ekg = M_Elektro::where('nama', 'like', 'ekg')->first();
        $me = Hasil_Melektro::where('id_elektro', $ekg->id)->get();
        $mau = Hasil_Melektro::where('id_elektro', 5)->get();
        $mr = Hasil_Mradio::where('id_radio', 1)->get();
        $kesimpulan = KesimpulanHasil::where('id_mcu', $this->aidi)->get();
        $data = Pendaftaran::with([
            'kesimpulanSaranAnamnesa',
            'kesimpulanSaranHematologi',
            'kesimpulanSaranFisikDokter',
            'kesimpulanSaranKimia',
            'kesimpulanSaranAudiometri',
            'kesimpulanSaranEkg',
            'kesimpulanSaranFaeces',
            'kesimpulanSaranNarkoba',
            'kesimpulanSaranRontgen',
            'kesimpulanSaranUrine',
        ])->select('pendaftaran.id', 'norm', 'pasien', 'usia', 'jk')
        ->where('id_mcu', $this->aidi)->get();
        return view('exports.kesimpulansaran', [
            'pendaftaran' => $data,
            'ma' => $ma,
            'mf' => $mf,
            'mhema' => $mhema,
            'mk' => $mk,
            'mu' => $mu,
            'mfa' => $mfa,
            'mn' => $mn,
            'me' => $me,
            'mau' => $mau,
            'mr' => $mr,
            'kesimpulan' => $kesimpulan
        ]);
    }
}
