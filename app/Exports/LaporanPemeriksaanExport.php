<?php

namespace App\Exports;

use App\Models\M_Perujuk;
use App\Models\Pendaftaran;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Auth;
use DB;

class LaporanPemeriksaanExport implements FromView,WithColumnFormatting
{

    private $from;
    private $to;
    private $pengirim;

    function __construct($bln, $thn, $jns)
    {
        $this->from = $bln;
        $this->to = $thn;
        $this->pengirim = $jns;
    }

    public function columnFormats(): array
    {
        return [
            'I' => '0',
        ];
    }

    public function view(): View
    {
        if ($this->pengirim == "semua") {
            return view('exports.laporanpemeriksaan', [
                'data' => Pendaftaran::with(['orderPemeriksaan', 'pembayaran'])
                    ->join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')
                    ->select('pendaftaran.*', 'm_perujuk.nama as perujuk')
                    ->where('batal', '0')
                    ->whereBetween('tanggal', [date('Y-m-d', strtotime($this->from)), date('Y-m-d', strtotime($this->to))])
                    ->get(),
                'from' => $this->from,
                'to' => $this->to,
                'pengirim' => $this->pengirim
            ]);
        } else {
            return view('exports.laporanpemeriksaan', [
                'data' => Pendaftaran::with(['orderPemeriksaan', 'pembayaran'])
                    ->join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')
                    ->select('pendaftaran.*', 'm_perujuk.nama as perujuk')
                    ->where('batal', '0')
                    ->where('id_perujuk', $this->pengirim)
                    ->whereBetween('tanggal', [date('Y-m-d', strtotime($this->from)), date('Y-m-d', strtotime($this->to))])
                    ->get(),
                'from' => $this->from,
                'to' => $this->to,
                'pengirim' => M_Perujuk::where('id',$this->pengirim)->select('nama')->get(),
            ]);
        }
    }
}
