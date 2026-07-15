<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Exports\PendapatanExport;
use App\Exports\RekapPendapatanExport;
use App\Exports\LaporanPemeriksaanExport;
use App\Exports\RekapPemeriksaanExport;
use App\Models\M_Perujuk;
use Maatwebsite\Excel\Facades\Excel;
use DB;

class PendapatanController extends Controller
{

    function filterpendapatan($from, $jfrom, $jto)
    {
        $data['besar'] = Pendaftaran::join('pembayaran', 'pembayaran.id_pendaftaran', 'pendaftaran.id')
            ->join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')
            ->where('pendaftaran.batal', '0')
            ->where('pendaftaran.tanggal', date('Y-m-d', strtotime($from)))
            ->select('pembayaran.*', 'pendaftaran.pasien', 'pendaftaran.norm', 'm_perujuk.nama as perujuk')->get();
        $data['kecil'] = Pendaftaran::join('pembayaran', 'pembayaran.id_pendaftaran', 'pendaftaran.id')
        ->join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')
        ->where('pendaftaran.batal', '0')
        ->where('pendaftaran.tanggal', date('Y-m-d', strtotime($from)))
        ->select('jenis_bayar as jenis', DB::raw('COUNT(jenis_bayar) as jumlah'), DB::raw('SUM(nilai) as total'))
        ->groupBy('jenis_bayar')->get();

        echo json_encode($data);
    }

    function rekappendapatan()
    {
        return view('pages.rekappendapatan');
    }

    function rekappemeriksaan()
    {
        return view('pages.rekappemeriksaan');
    }

    function laporanpemeriksaan()
    {
        $data['perujuk'] = M_Perujuk::where('status','1')->get();
        return view('pages.laporanpemeriksaan', $data);
    }

    function filterrekappendapatan($bulan, $tahun)
    {
        $data['header'] = Pendaftaran::with('perujuk')->join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')
            ->select('pendaftaran.tanggal', DB::raw('sum(pendaftaran.total) as total'), DB::raw('count(pendaftaran.tanggal) as totalpasien'), 'id_perujuk')
            ->whereMonth('pendaftaran.tanggal', $bulan)->whereYear('pendaftaran.tanggal', $tahun)
            ->where('batal', '0')
            ->groupBy('tanggal', 'id_perujuk')->orderBy('id_perujuk')->get();
        $data['side'] = Pendaftaran::with('perujuk')->join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')
            ->select(DB::raw('sum(pendaftaran.total) as total'), 'id_perujuk')
            ->whereMonth('pendaftaran.tanggal', $bulan)->whereYear('pendaftaran.tanggal', $tahun)
            ->where('batal', '0')
            ->groupBy('id_perujuk')->orderBy('id_perujuk')->get();
        $data['pasien'] = Pendaftaran::select(DB::raw('count(tanggal) as totalpasien'), 'tanggal')
            ->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)
            ->where('batal', '0')
            ->groupBy('tanggal')->get();
        return response()->json($data);
    }

    function index()
    {
        return view('pages.pendapatan');
    }

    function datarekappemeriksaan(Request $req)
    {
        $data['header'] = Pendaftaran::join('pemeriksaan', 'pendaftaran.id', 'pemeriksaan.id_pendaftaran')
            ->select('pendaftaran.tanggal', 'pemeriksaan.jenis', 'pemeriksaan.layanan', DB::raw('count(layanan) as jumlah'))
            ->whereMonth('tanggal', $req->bulan)->whereYear('tanggal', $req->tahun)
            ->where('batal', '0')->where('pemeriksaan.jenis', $req->jenis)
            ->groupBy('pendaftaran.tanggal', 'pemeriksaan.layanan', 'pemeriksaan.jenis')->orderBy('pemeriksaan.layanan')->get();
        $data['side'] = Pendaftaran::join('pemeriksaan', 'pendaftaran.id', 'pemeriksaan.id_pendaftaran')
            ->select('pemeriksaan.jenis', 'pemeriksaan.layanan', DB::raw('count(layanan) as jumlah'))
            ->whereMonth('tanggal', $req->bulan)->whereYear('tanggal', $req->tahun)
            ->where('batal', '0')->where('pemeriksaan.jenis', $req->jenis)
            ->groupBy('pemeriksaan.layanan', 'pemeriksaan.jenis')->orderBy('pemeriksaan.layanan')->get();
        return response()->json($data);
    }

    function export(Request $req)
    {
        return Excel::download(new PendapatanExport($req->from, $req->jfrom, $req->jto), 'PENDAPATAN_' . str_replace("-", "", $req->from) . '.xlsx');
    }

    function exportrekap(Request $req)
    {
        return Excel::download(new RekapPendapatanExport($req->bulan, $req->tahun), 'REKAP_PENDAPATAN.xlsx');
    }

    function exportrekappemeriksaan(Request $req)
    {
        return Excel::download(new RekapPemeriksaanExport($req->bulan, $req->tahun, $req->jenis), 'REKAP_PEMERIKSAAN.xlsx');
    }

    function exportlaporanpemeriksaan(Request $req)
    {
        return Excel::download(new LaporanPemeriksaanExport($req->from, $req->to, $req->pengirim), 'LAPORAN_PEMERIKSAAN.xlsx');
    }

    function datalaporanpemeriksaan(Request $req)
    {
        if ($req->pengirim == "semua") {
            $data = Pendaftaran::with(['orderPemeriksaan', 'pembayaran'])
                ->join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')
                ->select('pendaftaran.*', 'm_perujuk.nama as perujuk')
                ->where('batal', '0')
                ->whereBetween('tanggal', [date('Y-m-d', strtotime($req->from)), date('Y-m-d', strtotime($req->to))])
                ->get();
        } else {
            $data = Pendaftaran::with(['orderPemeriksaan', 'pembayaran'])
                ->join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')
                ->select('pendaftaran.*', 'm_perujuk.nama as perujuk')
                ->where('batal', '0')
                ->where('id_perujuk', $req->pengirim)
                ->whereBetween('tanggal', [date('Y-m-d', strtotime($req->from)), date('Y-m-d', strtotime($req->to))])
                ->get();
        }

        return response()->json($data);
    }
}
