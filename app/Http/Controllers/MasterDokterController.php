<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Models\M_Dokter;
use RealRashid\SweetAlert\Facades\Alert;

class MasterDokterController extends Controller
{
    function index()
    {
        return view('pages.masterdokter');
    }

    function tabelMasterDokter()
    {
        return Datatables::of(M_Dokter::all())->make(true);
    }

    function postMasterDokter(Request $req)
    {
        $req->validate([
            'nama_dokter' => 'required',
            'jenis_dokter' => 'required',
        ], [
            'nama_dokter.required' => 'Nama dokter harus diisi',
            'jenis_dokter.required' => 'Pilih jenis dokter dahulu'
        ]);

        try {
            if ($req->hasFile('ttd')) {
                $file = $req->file('ttd');
                $namafile = time() . str_replace(' ','_',$file->getClientOriginalName());
                $up = $file->move('ttd_dokter/', $namafile);
                if ($up) {
                    M_Dokter::create([
                        'nama_dokter' => $req->nama_dokter,
                        'jenis_dokter' => $req->jenis_dokter,
                        'ttd' => $namafile
                    ]);
                } else {
                    Alert::error('Gagal', 'gagal upload file ttd');
                    return redirect()->back();
                }
            } else {
                M_Dokter::create([
                    'nama_dokter' => $req->nama_dokter,
                    'jenis_dokter' => $req->jenis_dokter,
                    'ttd' => ''
                ]);
            }
            Alert::success('Berhasil', 'Data master dokter berhasil ditambahkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('master/dokter');
    }

    function ubahMasterDokter(Request $req)
    {
        $req->validate([
            'nama_dokter' => 'required',
            'jenis_dokter' => 'required',
        ], [
            'nama_dokter.required' => 'Nama dokter harus diisi',
            'jenis_dokter.required' => 'Pilih jenis dokter dahulu'
        ]);

        try {
            if ($req->hasFile('ttd')) {
                $file = $req->file('ttd');
                $namafile = time() . str_replace(' ','_',$file->getClientOriginalName());
                $up = $file->move('ttd_dokter/', $namafile);
                if ($up) {
                    $cek_ttd = M_Dokter::findOrFail($req->id_dokter);
                    // if ($cek_ttd->ttd != '') {
                    //     unlink('ttd_dokter/'.$cek_ttd->ttd);
                    // }
                    M_Dokter::where('id', $req->id_dokter)->update([
                        'nama_dokter' => $req->nama_dokter,
                        'jenis_dokter' => $req->jenis_dokter,
                        'ttd' => $namafile
                    ]);
                } else {
                    Alert::error('Gagal', 'gagal upload file ttd');
                    return redirect()->back();
                }
            } else {
                M_Dokter::where('id', $req->id_dokter)->update([
                    'nama_dokter' => $req->nama_dokter,
                    'jenis_dokter' => $req->jenis_dokter,
                ]);
            }
            Alert::success('Berhasil', 'Data master dokter berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('master/dokter');
    }

    function ajaxSelectMasterDokter(Request $req)
    {
        $data = M_Dokter::findOrFail($req->id_dokter);
        return response()->json($data);
    }

    function hapusMasterDokter(Request $req)
    {
        M_Dokter::findOrFail($req->dokter);
        try {
            M_Dokter::where('id', $req->dokter)->delete();
            Alert::success('Berhasil', 'Data master dokter berhasil dihapus');
        } catch (\Throwable $th) {
            Alert::error('Gagal', 'Terjadi kesalahan');
        }
        return redirect('master/dokter');
    }
}
