<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\M_Bank;
use App\Models\M_Jenis;
use App\Models\M_Perujuk;
use Auth;
use Alert;
use Yajra\DataTables\Datatables;

class MasterPendaftaranController extends Controller
{

    function dataperujuk()
    {
        return Datatables::of(M_Perujuk::join('m_jenis', 'm_perujuk.id_jenis','m_jenis.id')->select('m_perujuk.*', 'm_jenis.nama as jenis')->get())->make(true);
    }

    function datajenis()
    {
        return Datatables::of(M_Jenis::all())->make(true);
    }

    function databank()
    {
        return Datatables::of(M_Bank::all())->make(true);
    }

    function mjenis()
    {
        $data['data'] = M_Jenis::all();
        return view('pages.mjenis', $data);
    }

    function editjenisperujuk(Request $req){
        $data = M_Jenis::where('id', $req->id)->first();
        return response()->json($data);
    }

    function editperujuk(Request $req){
        $data = M_Perujuk::leftJoin('m_jenis', 'm_perujuk.id_jenis','m_jenis.id')->where('m_perujuk.id', $req->id)->select('m_perujuk.*', 'm_jenis.nama as jenis')->first();
        return response()->json($data);
    }

    function editbank(Request $req){
        $data = M_Bank::where('id', $req->id)->first();
        return response()->json($data);
    }

    function mperujuk(){
        $data['jenis'] = M_Jenis::where('status', '1')->get();
        return view('pages.mperujuk', $data);
    }

    function mbank()
    {
        return view('pages.mbank');
    }

    function savemjenis(Request $req)
    {
        $req->validate([
            'nama' => 'required',
        ], [
            'nama.required' => 'Nama layanan tidak boleh kosong',
        ]);

        try {
            M_Jenis::create([
                'nama' => $req->nama,
                'status' => '1',
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama
            ]);
            Alert::success('Berhasil', 'data jenis perujuk berhasil ditambahkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pendaftaran/jenis');
    }

    function savemperujuk(Request $req)
    {
        $req->validate([
            'nama' => 'required',
            'pic' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'alamat' => 'required',
            'marketing' => 'required',
            'umum' => 'required',
            'khusus' => 'required',
            'persenmarket' => 'required',
            'keterangan' => 'required',
        ], [
            'nama.required' => 'Nama perujuk tidak boleh kosong',
            'pic.required' => 'Penanggung jawab perujuk tidak boleh kosong',
            'telp.required' => 'Nomor telepon tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'alamat.required' => 'Alamat tidak boleh kosong',
            'marketing.required' => 'Marketing tidak boleh kosong',
            'umum.required' => 'Persen umum tidak boleh kosong',
            'khusus.required' => 'Persen khusus tidak boleh kosong',
            'persenmarket.required' => 'Persen marketing tidak boleh kosong',
            'keterangan.required' => 'Keterangan tidak boleh kosong',
        ]);

        try {
            M_Perujuk::create([
                'id_jenis' => $req->jenis,
                'nama' => $req->nama,
                'pic' => $req->pic,
                'telp' => $req->phone,
                'email' => $req->email,
                'alamat' => $req->alamat,
                'keterangan' => $req->keterangan,
                'marketing' => $req->marketing,
                'persen_umum' => $req->umum,
                'persen_khusus' => $req->khusus,
                'persen_marketing' => $req->persenmarket,
                'status' => "1",
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama
            ]);
            Alert::success('Berhasil', 'data perujuk berhasil ditambahkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pendaftaran/perujuk');
    }

    function savembank(Request $req)
    {
        $req->validate([
            'nama' => 'required',
        ], [
            'nama.required' => 'Nama bank tidak boleh kosong',
        ]);

        try {
            M_bank::create([
                'nama' => $req->nama,
                'status' => '1',
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama
            ]);
            Alert::success('Berhasil', 'data bank berhasil ditambahkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pendaftaran/bank');
    }

    function ubahmjenis(Request $req)
    {
        $req->validate([
            'edit_nama' => 'required',
        ], [
            'edit_nama.required' => 'Nama layanan tidak boleh kosong',
        ]);

        M_Jenis::findOrFail($req->edit_id);

        try {
            M_Jenis::where('id', $req->edit_id)->update([
                'nama' => $req->edit_nama,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama
            ]);
            Alert::success('Berhasil', 'data jenis perujuk berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pendaftaran/jenis');
    }

    function ubahmperujuk(Request $req)
    {
        $req->validate([
            'edit_nama' => 'required',
            'edit_pic' => 'required',
            'edit_phone' => 'required',
            'edit_email' => 'required',
            'edit_alamat' => 'required',
            'edit_marketing' => 'required',
            'edit_umum' => 'required',
            'edit_khusus' => 'required',
            'edit_persenmarket' => 'required',
            'edit_keterangan' => 'required',
        ], [
            'edit_nama.required' => 'Nama perujuk tidak boleh kosong',
            'edit_pic.required' => 'Penanggung jawab perujuk tidak boleh kosong',
            'edit_telp.required' => 'Nomor telepon tidak boleh kosong',
            'edit_email.required' => 'Email tidak boleh kosong',
            'edit_alamat.required' => 'Alamat tidak boleh kosong',
            'edit_marketing.required' => 'Marketing tidak boleh kosong',
            'edit_umum.required' => 'Persen umum tidak boleh kosong',
            'edit_khusus.required' => 'Persen khusus tidak boleh kosong',
            'edit_persenmarket.required' => 'Persen marketing tidak boleh kosong',
            'edit_keterangan.required' => 'Keterangan tidak boleh kosong',
        ]);

        M_Perujuk::findOrFail($req->edit_id);

        try {
            M_Perujuk::where('id', $req->edit_id)->update([
                'id_jenis' => $req->edit_jenis,
                'nama' => $req->edit_nama,
                'pic' => $req->edit_pic,
                'telp' => $req->edit_phone,
                'email' => $req->edit_email,
                'alamat' => $req->edit_alamat,
                'keterangan' => $req->edit_keterangan,
                'marketing' => $req->edit_marketing,
                'persen_umum' => $req->edit_umum,
                'persen_khusus' => $req->edit_khusus,
                'persen_marketing' => $req->edit_persenmarket,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama
            ]);
            Alert::success('Berhasil', 'data perujuk berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pendaftaran/perujuk');
    }

    function ubahmbank(Request $req)
    {
        $req->validate([
            'edit_nama' => 'required',
        ], [
            'edit_nama.required' => 'Nama bank tidak boleh kosong',
        ]);

        M_Bank::findOrFail($req->edit_id);

        try {
            M_Bank::where('id', $req->edit_id)->update([
                'nama' => $req->edit_nama,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama
            ]);
            Alert::success('Berhasil', 'data bank berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pendaftaran/bank');
    }

    function hapusmjenis($id,$status)
    {
        M_Jenis::findOrFail($id);
        try {
            M_Jenis::where('id', $id)->update([
                'status' => $status,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'status data jenis perujuk berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/pendaftaran/jenis');
    }

    function hapusmperujuk($id,$status)
    {
        M_Perujuk::findOrFail($id);
        try {
            M_Perujuk::where('id', $id)->update([
                'status' => $status,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'status data perujuk berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/pendaftaran/perujuk');
    }

    function hapusmbank($id,$status)
    {
        M_Bank::findOrFail($id);
        try {
            M_Bank::where('id', $id)->update([
                'status' => $status,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'status data bank berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/pendaftaran/bank');
    }
}
