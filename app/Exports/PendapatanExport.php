<?php

namespace App\Exports;

use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Auth;
use DB;

class PendapatanExport implements FromView, WithColumnFormatting
{

    private $from;
    private $jfrom;
    private $jto;

    function __construct($f, $jf, $jt)
    {
        $this->from = $f;
        $this->jfrom = $jf;
        $this->jto = $jt;
    }

    public function columnFormats(): array
    {
        return [
            'B' => '0',
        ];
    }

    public function view(): View
    {
        if ($this->from == "") {
            return view('exports.pendapatan', [
                // 'pendapatan' => Pembayaran::join('pendaftaran', 'id_pendaftaran', 'pendaftaran.id')->join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')->select('pembayaran.*', 'pendaftaran.pasien', 'pendaftaran.norm', 'm_perujuk.nama as perujuk')->get(),
                'pendapatan' => Pendaftaran::leftJoin('pembayaran', 'pendaftaran.id', 'pembayaran.id_pendaftaran')
                ->join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')
                ->where('pendaftaran.batal', '0')
                ->where('pendaftaran.tangggal', date('Y-m-d', strtotime($this->from)))
                ->select('pembayaran.jenis_bayar', 'pendaftaran.*', 'pendaftaran.norm','m_perujuk.nama as perujuk')->get(),
                'jenis' => Pembayaran::select('jenis_bayar as jenis', DB::raw('COUNT(jenis_bayar) as jumlah'), DB::raw('SUM(nilai) as total'))->groupBy('jenis_bayar')->get(),
                'petugas' => Auth::user()->nama,
                'from' => $this->from,
                'jfrom' => $this->jfrom,
                'jto' => $this->jto
            ]);
        } else {
            return view('exports.pendapatan', [
                // 'pendapatan' => Pembayaran::join('pendaftaran', 'id_pendaftaran', 'pendaftaran.id')
                // ->join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')
                // ->where('pendaftaran.batal', '0')
                // ->where('pembayaran.tanggal_bayar', date('Y-m-d', strtotime($this->from)))
                // ->select('pembayaran.*', 'pendaftaran.pasien', 'pendaftaran.norm','m_perujuk.nama as perujuk')->get(),
                'pendapatan' => Pendaftaran::leftJoin('pembayaran', 'pendaftaran.id', 'pembayaran.id_pendaftaran')
                ->join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')
                ->where('pendaftaran.batal', '0')
                ->where('pendaftaran.tanggal', date('Y-m-d', strtotime($this->from)))
                ->select('pembayaran.jenis_bayar', 'pendaftaran.*', 'm_perujuk.nama as perujuk')->get(),
                'jenis' => Pembayaran::join('pendaftaran', 'id_pendaftaran', 'pendaftaran.id')->where('pendaftaran.batal', '0')->where('tanggal_bayar', date('Y-m-d', strtotime($this->from)))->select('jenis_bayar as jenis', DB::raw('COUNT(jenis_bayar) as jumlah'), DB::raw('SUM(nilai) as total'))->where('pendaftaran.batal', '0')->groupBy('jenis_bayar')->get(),
                'petugas' => Auth::user()->nama,
                'from' => $this->from,
                'jfrom' => $this->jfrom,
                'jto' => $this->jto
            ]);
        }
    }
}
