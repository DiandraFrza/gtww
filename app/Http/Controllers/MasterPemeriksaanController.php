<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\M_Lab;
use App\Models\M_Radio;
use App\Models\M_Elektro;
use App\Models\M_Fisik;
use Alert;
use App\Models\D_tarif_paket;
use App\Models\H_tarif_paket;
use App\Models\M_Perujuk;
use App\Models\Hasil_Mlab;
use App\Models\Hasil_Mradio;
use App\Models\Hasil_Melektro;
use App\Models\Hasil_Mfisik;
use App\Models\M_Dokter;
use Auth;
use Yajra\DataTables\Datatables;

class MasterPemeriksaanController extends Controller
{

    function dataradio()
    {
        return Datatables::of(M_Radio::all())->make(true);
    }

    function datalab()
    {
        return Datatables::of(M_Lab::all())->make(true);
    }

    function dataelektro()
    {
        return Datatables::of(M_Elektro::all())->make(true);
    }

    function datafisik()
    {
        return Datatables::of(M_Fisik::all())->make(true);
    }

    function datapaket()
    {
        $data = H_tarif_paket::join('m_perujuk', 'h_tarif_paket.id_perujuk', 'm_perujuk.id')
            ->select('h_tarif_paket.*', 'm_perujuk.nama')
            ->where('m_perujuk.status', '1')->get();
        return Datatables::of($data)->make(true);
    }

    function dataEventPaket(Request $req){
        $data = H_tarif_paket::where('tahun', $req->tahun)->where('id_perujuk', $req->perujuk)->where('status', 1)
        ->select('event')->groupBy('event')->get();
        return response()->json($data);
    }

    function ajax_request_paket(Request $req){
        $data = H_tarif_paket::where('tahun', $req->tahun)->where('id_perujuk', $req->perujuk)->where('event', $req->event)->where('status', 1)
        ->select('nama_paket')->get();
        return response()->json($data);
    }

    function dataPaketByEvent(Request $req){
        $data = H_tarif_paket::where('event', $req->event)->where('status', 1)->select('id', 'nama_paket')->get();
        return response()->json($data);
    }

    function editlab(Request $req) 
    {
        $data = M_Lab::where('id', '=', $req->id)->first();
        return response()->json($data);
    }

    function editradio(Request $req) 
    {
        $data = M_Radio::where('id', '=', $req->id)->first();
        return response()->json($data);
    }

    function editelektro(Request $req) 
    {
        $data = M_Elektro::where('id', '=', $req->id)->first();
        return response()->json($data);
    }

    function editfisik(Request $req) 
    {
        $data = M_Fisik::where('id', '=', $req->id)->first();
        return response()->json($data);
    }

    function datalayanan($layanan)
    {
        switch ($layanan) {
            case 'Laboratorium':
                $data = M_Lab::where('status', '1')->get();
                break;
            case 'Radiologi':
                $data = M_Radio::where('status', '1')->get();
                break;
            case 'Elektromedis':
                $data = M_Elektro::where('status', '1')->get();
                break;
            case 'Fisik':
                $data = M_Fisik::where('status', '1')->get();
                break;
            default:
                $data = 'Pilih Jenis Layanan';
                break;
        }

        echo json_encode($data);
    }

    function mlab()
    {
        return view('pages.mlab');
    }

    function mradio()
    {
        return view('pages.mradio');
    }

    function melektro()
    {
        return view('pages.melektro');
    }

    function mfisik()
    {
        return view('pages.mfisik');
    }

    function mtpaket()
    {
        return view('pages.mtpaket');
    }

    function formmtpaket()
    {
        $data['perujuk'] = M_Perujuk::select('id', 'nama')->where('status', '1')->get();
        $data['dokter'] = M_Dokter::all();
        return view('pages.formmtpaket', $data);
    }

    function tariflayanan($jenis, $id)
    {
        if ($jenis == "Laboratorium") {
            echo json_encode(M_Lab::where('id', $id)->get('tarif'));
        } else if ($jenis == "Radiologi") {
            echo json_encode(M_Radio::where('id', $id)->get('tarif'));
        } else if ($jenis == "Elektromedis") {
            echo json_encode(M_Elektro::where('id', $id)->get('tarif'));
        } else if ($jenis == "Fisik") {
            echo json_encode(M_Fisik::where('id', $id)->get('tarif'));
        }
    }

    function editmtpaket($param)
    {
        H_tarif_paket::findOrFail($param);
        $data['dokter'] = M_Dokter::all();
        $data['perujuk'] = M_Perujuk::select('id', 'nama')->get();
        $data['head'] = H_tarif_paket::with(['detailtp'])->where('id', $param)->get();
        return view('pages.editmtpaket', $data);
    }

    function savemlab(Request $req)
    {
        $req->validate([
            'nama' => 'required',
            'tarif' => 'required'
        ], [
            'nama.required' => 'Nama layanan tidak boleh kosong',
            'tarif.required' => 'Tarif layanan tidak boleh kosong',
        ]);

        try {
            M_lab::create([
                'nama' => $req->nama,
                'tarif' => str_replace(',', '.', str_replace('.', '', $req->tarif)),
                'status' => '1',
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama
            ]);
            Alert::success('Berhasil', 'data pemeriksaan laboratorium berhasil ditambahkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pemeriksaan/laboratorium');
    }

    function savemradio(Request $req)
    {
        $req->validate([
            'nama' => 'required',
            'tarif' => 'required'
        ], [
            'nama.required' => 'Nama layanan tidak boleh kosong',
            'tarif.required' => 'Tarif layanan tidak boleh kosong',
        ]);

        try {
            M_Radio::create([
                'nama' => $req->nama,
                'tarif' => str_replace(',', '.', str_replace('.', '', $req->tarif)),
                'status' => '1',
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama
            ]);
            Alert::success('Berhasil', 'data pemeriksaan radiologi berhasil ditambahkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pemeriksaan/radiologi');
    }

    function savemelektro(Request $req)
    {
        $req->validate([
            'nama' => 'required',
            'tarif' => 'required'
        ], [
            'nama.required' => 'Nama layanan tidak boleh kosong',
            'tarif.required' => 'Tarif layanan tidak boleh kosong',
        ]);

        try {
            M_Elektro::create([
                'nama' => $req->nama,
                'tarif' => str_replace(',', '.', str_replace('.', '', $req->tarif)),
                'status' => '1',
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama
            ]);
            Alert::success('Berhasil', 'data pemeriksaan elektromedis berhasil ditambahkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pemeriksaan/elektromedis');
    }

    function savemfisik(Request $req)
    {
        $req->validate([
            'nama' => 'required',
            'tarif' => 'required'
        ], [
            'nama.required' => 'Nama layanan tidak boleh kosong',
            'tarif.required' => 'Tarif layanan tidak boleh kosong',
        ]);

        try {
            M_Fisik::create([
                'nama' => $req->nama,
                'tarif' => str_replace(',', '.', str_replace('.', '', $req->tarif)),
                'status' => '1',
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama
            ]);
            Alert::success('Berhasil', 'data pemeriksaan fisik berhasil ditambahkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pemeriksaan/fisik');
    }

    function savemtpaket(Request $req)
    {
        $req->validate([
            'perujuk' => 'required',
            'nama' => 'required',
            'tahun' => 'required',
            'event' => 'required',
            'tariftotal' => 'required',
            'tarifakhir' => 'required',
            'diskon' => 'required',
            'detail' => 'required',
        ], [
            'perujuk.required' => "Pilih perujuk terlebih dahulu",
            'tahun.required' => "Pilih tahun terlebih dahulu",
            'nama.required' => "Nama paket tidak boleh kosong",
            'event.required' => "Event tidak boleh kosong",
            'tariftotal.required' => "Tarif total tidak boleh kosong",
            'diskon.required' => "Diskon tidak boleh kosong",
            'tarifakhir.required' => "Tarif akhir tidak boleh kosong",
            'detail.required' => "Detail paket tidak boleh kosong",
        ]);

        try {
            $detail = json_decode($req->detail[0]);

            $id = H_tarif_paket::create([
                'id_perujuk' => $req->perujuk,
                'nama_paket' => $req->nama,
                'tahun' => $req->tahun,
                'event' => $req->event,
                'tarif_total' => str_replace(",","",$req->tariftotal),
                'diskon' => str_replace(",","",$req->diskon),
                'tarif_akhir' => str_replace(",","",$req->tarifakhir),
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
                'status' => '1'
            ])->id;

            for ($i = 0; $i < sizeof($detail); $i++) {
                D_tarif_paket::create([
                    'id_head' => $id,
                    'id_layanan' => $detail[$i]->idlayanan,
                    'jenis_layanan' => $detail[$i]->jenis,
                    'nama_layanan' => $detail[$i]->namalayanan,
                    'tarif' => $detail[$i]->tarif
                ]);
            }
            Alert::success('Berhasil', 'data paket tarif berhasil ditambahkan');
            return redirect('/pemeriksaan/paket/tarif');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
            return redirect('/pemeriksaan/paket/tarif/form');
        }
    }

    function ubahmlab(Request $req)
    {
        $req->validate([
            'edit_nama' => 'required',
            'edit_tarif' => 'required'
        ], [
            'edit_nama.required' => 'Nama layanan tidak boleh kosong',
            'edit_tarif.required' => 'Tarif layanan tidak boleh kosong',
        ]);
        
        M_lab::findOrFail($req->edit_id);

        try {
            M_lab::where('id', $req->edit_id)->update([
                'nama' => $req->edit_nama,
                'tarif' => str_replace(',', '.', str_replace('.', '', $req->edit_tarif)),
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama
            ]);
            Alert::success('Berhasil', 'data pemeriksaan laboratorium berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pemeriksaan/laboratorium');
    }

    function ubahmradio(Request $req)
    {
        $req->validate([
            'edit_nama' => 'required',
            'edit_tarif' => 'required'
        ], [
            'edit_nama.required' => 'Nama layanan tidak boleh kosong',
            'edit_tarif.required' => 'Tarif layanan tidak boleh kosong',
        ]);

        M_Radio::findOrFail($req->edit_id);

        try {
            M_Radio::where('id', $req->edit_id)->update([
                'nama' => $req->edit_nama,
                'tarif' => str_replace(',', '.', str_replace('.', '', $req->edit_tarif)),
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama
            ]);
            Alert::success('Berhasil', 'data pemeriksaan radiologi berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pemeriksaan/radiologi');
    }

    function ubahmelektro(Request $req)
    {
        $req->validate([
            'edit_nama' => 'required',
            'edit_tarif' => 'required'
        ], [
            'edit_nama.required' => 'Nama layanan tidak boleh kosong',
            'edit_tarif.required' => 'Tarif layanan tidak boleh kosong',
        ]);

        M_Elektro::findOrFail($req->edit_id);

        try {
            M_Elektro::where('id', $req->edit_id)->update([
                'nama' => $req->edit_nama,
                'tarif' =>str_replace(',', '.', str_replace('.', '', $req->edit_tarif)),
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama
            ]);
            Alert::success('Berhasil', 'data pemeriksaan elektromedis berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pemeriksaan/elektromedis');
    }

    function ubahmfisik(Request $req)
    {
        $req->validate([
            'edit_nama' => 'required',
            'edit_tarif' => 'required'
        ], [
            'edit_nama.required' => 'Nama layanan tidak boleh kosong',
            'edit_tarif.required' => 'Tarif layanan tidak boleh kosong',
        ]);

        M_Fisik::findOrFail($req->edit_id);

        try {
            M_Fisik::where('id', $req->edit_id)->update([
                'nama' => $req->edit_nama,
                'tarif' => str_replace(',', '.', str_replace('.', '', $req->edit_tarif)),
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama
            ]);
            Alert::success('Berhasil', 'data pemeriksaan fisik berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pemeriksaan/fisik');
    }

    function ubahmtpaket(Request $req)
    {

        $req->validate([
            'perujuk' => 'required',
            'nama' => 'required',
            'tahun' => 'required',
            'event' => 'required',
            'tariftotal' => 'required',
            'tarifakhir' => 'required',
            'diskon' => 'required',
        ], [
            'perujuk.required' => "Pilih perujuk terlebih dahulu",
            'tahun.required' => "Pilih tahun terlebih dahulu",
            'nama.required' => "Nama paket tidak boleh kosong",
            'event.required' => "Event tidak boleh kosong",
            'tariftotal.required' => "Tarif total tidak boleh kosong",
            'diskon.required' => "Diskon tidak boleh kosong",
            'tarifakhir.required' => "Tarif akhir tidak boleh kosong",
        ]);

        H_tarif_paket::findOrFail($req->id);

        try {
            $detail = json_decode($req->detail[0]);

            H_tarif_paket::where('id', $req->id)->update([
                'id_perujuk' => $req->perujuk,
                'nama_paket' => $req->nama,
                'tahun' => $req->tahun,
                'event' => $req->event,
                'tarif_total' => str_replace(',','',$req->tariftotal),
                'diskon' => str_replace(',','',$req->diskon),
                'tarif_akhir' => str_replace(',','',$req->tarifakhir),
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);

            for ($i = 0; $i < sizeof($detail); $i++) {
                if (D_tarif_paket::find($detail[$i]->id)) {
                    D_tarif_paket::where('id', $detail[$i]->id)->update([
                        'jenis_layanan' => $detail[$i]->jenis_layanan,
                        'nama_layanan' => $detail[$i]->nama_layanan,
                        'tarif' => $detail[$i]->tarif
                    ]);
                } else {
                    D_tarif_paket::create([
                        'id_head' => $req->id,
                        'id_layanan' => $detail[$i]->id_layanan,
                        'jenis_layanan' => $detail[$i]->jenis_layanan,
                        'nama_layanan' => $detail[$i]->nama_layanan,
                        'tarif' => $detail[$i]->tarif
                    ]);
                }
            }

            Alert::success('Berhasil', 'data paket tarif berhasil diubah');
            return redirect('/pemeriksaan/paket/tarif');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
            return redirect('/pemeriksaan/paket/tarif/edit/' . $req->id);
        }
    }

    function hapusmlab($id, $status)
    {
        M_lab::findOrFail($id);
        try {
            M_lab::where('id', $id)->update([
                'status' => $status,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'status data pemeriksaan laboratorium berhasil diupdate');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/pemeriksaan/laboratorium');
    }

    function hapusmradio($id, $status)
    {
        M_Radio::findOrFail($id);
        try {
            M_Radio::where('id', $id)->update([
                'status' => $status,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'status data pemeriksaan radiologi berhasil diupdate');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/pemeriksaan/radiologi');
    }

    function hapusmelektro($id, $status)
    {
        M_Elektro::findOrFail($id);
        try {
            M_Elektro::where('id', $id)->update([
                'status' => $status,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'status data pemeriksaan elektromedis berhasil diupdate');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/pemeriksaan/elektromedis');
    }

    function hapusmfisik($id, $status)
    {
        M_Fisik::findOrFail($id);
        try {
            M_Fisik::where('id', $id)->update([
                'status' => $status,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'status data pemeriksaan fisik berhasil diupdate');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/pemeriksaan/fisik');
    }

    function hapusmtpaket($id, $status)
    {
        H_tarif_paket::findOrFail($id);
        try {
            H_tarif_paket::where('id', $id)->update([
                'status' => $status,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'status data tarif paket berhasil diupdate');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/pemeriksaan/paket/tarif');
    }

    function hapusdetail($id)
    {
        try {
            D_tarif_paket::where('id', $id)->delete();
            echo json_encode(['status' => true]);
        } catch (\Throwable $th) {
            echo json_encode(['status' => false]);
        }
    }

    function formhasillab($id)
    {
        M_Lab::findOrFail($id);
        $data['lab'] = M_Lab::where('id', $id)->first();
        return view('pages.formhasillab', $data);
    }

    function formhasilradio($id)
    {
        M_Radio::findOrFail($id);
        $data['radio'] = M_Radio::where('id', $id)->first();
        return view('pages.formhasilradio', $data);
    }

    function formhasilelektro($id)
    {
        M_Elektro::findOrFail($id);
        $data['elektro'] = M_Elektro::with('data_dokter')->where('id', $id)->first();
        return view('pages.formhasilelektro', $data);
    }

    function formhasilfisik($id)
    {
        M_Fisik::findOrFail($id);
        $data['fisik'] = M_Fisik::where('id', $id)->first();
        return view('pages.formhasilfisik', $data);
    }

    function posthasilmlab(Request $req)
    {
        M_Lab::findOrFail($req->id);

        try {

            $hasil = json_decode($req->hasil);

            M_Lab::where('id', $req->id)->update([
                'keterangan' => $req->ket
            ]);

            for ($i = 0; $i < sizeof($hasil); $i++) {
                if ($hasil[$i]->id == '0') {
                    Hasil_Mlab::create([
                        'id_lab' => $req->id,
                        'nama_grup' => $hasil[$i]->ngh,
                        'nama_hasil' => $hasil[$i]->nh,
                        'nomor_urut' => $hasil[$i]->nu,
                        'metode' => $hasil[$i]->metod,
                        'nilai_rujukan' => $hasil[$i]->nr,
                        'jenis' => $hasil[$i]->jenis,
                        'kd' => $hasil[$i]->kd,
                        'ld' => $hasil[$i]->ld,
                        'sd' => $hasil[$i]->sd,
                        'min' => $hasil[$i]->min,
                        'max' => $hasil[$i]->max,
                        'rnr' => $hasil[$i]->rnr,
                        'np' => $hasil[$i]->np,
                        'lmin' => $hasil[$i]->lmin,
                        'lmax' => $hasil[$i]->lmax,
                        'pmin' => $hasil[$i]->pmin,
                        'pmax' => $hasil[$i]->pmax,
                        'normal' => $hasil[$i]->normal,
                        'has_kesimpulan_saran' => $hasil[$i]->kesimpulan_saran
                    ]);
                }
            }
            Alert::success('Berhasil', 'Hasil master laboratorium berhasil disimpan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/pemeriksaan/laboratorium');
    }

    function posthasilmradio(Request $req)
    {
        M_Radio::findOrFail($req->id);

        try {

            $hasil = json_decode($req->hasil);

            M_Radio::where('id', $req->id)->update([
                'keterangan' => $req->ket
            ]);

            for ($i = 0; $i < sizeof($hasil); $i++) {
                if ($hasil[$i]->id == '0') {
                    Hasil_Mradio::create([
                        'id_radio' => $req->id,
                        'nama_hasil' => $hasil[$i]->nh,
                        'nomor_urut' => $hasil[$i]->nu,
                        'default_teks' => $hasil[$i]->default,
                        'has_kesimpulan_saran' => $hasil[$i]->kesimpulan_saran
                    ]);
                }
            }
            Alert::success('Berhasil', 'Hasil master radiologi berhasil disimpan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/pemeriksaan/radiologi');
    }

    function posthasilmelektro(Request $req)
    {
        M_Elektro::findOrFail($req->id);

        try {

            $hasil = json_decode($req->hasil);

            M_Elektro::where('id', $req->id)->update([
                'keterangan' => $req->ket
            ]);

            for ($i = 0; $i < sizeof($hasil); $i++) {
                if ($hasil[$i]->id == '0') {
                    Hasil_Melektro::create([
                        'id_elektro' => $req->id,
                        'nama_hasil' => $hasil[$i]->nh,
                        'nomor_urut' => $hasil[$i]->nu,
                        'default_teks' => $hasil[$i]->default,
                        'has_kesimpulan_saran' => $hasil[$i]->kesimpulan_saran
                    ]);
                }
            }
            Alert::success('Berhasil', 'Hasil master elektromedis berhasil disimpan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/pemeriksaan/elektromedis');
    }

    function posthasilmfisik(Request $req)
    {
        M_Fisik::findOrFail($req->id);

        try {

            $hasil = json_decode($req->hasil);

            M_Fisik::where('id', $req->id)->update([
                'keterangan' => $req->ket
            ]);

            for ($i = 0; $i < sizeof($hasil); $i++) {
                if ($hasil[$i]->id == '0') {
                    Hasil_Mfisik::create([
                        'id_fisik' => $req->id,
                        'nama_grup' => $hasil[$i]->ng,
                        'nama_hasil' => $hasil[$i]->nh,
                        'nomor_urut' => $hasil[$i]->nu,
                        'default_teks' => $hasil[$i]->default,
                        'cetak_tebal' => $hasil[$i]->cetak,
                        'has_kesimpulan_saran' => $hasil[$i]->kesimpulan_saran
                    ]);
                }
            }
            Alert::success('Berhasil', 'Hasil master fisik berhasil disimpan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/pemeriksaan/fisik');
    }

    function datahasillab($id)
    {
        $data = Hasil_Mlab::where('id_lab', $id)->get();
        echo json_encode($data);
    }

    function datahasilradio($id)
    {
        $data = Hasil_Mradio::where('id_radio', $id)->get();
        echo json_encode($data);
    }

    function datahasilelektro($id)
    {
        $data = Hasil_Melektro::where('id_elektro', $id)->get();
        echo json_encode($data);
    }

    function datahasilfisik($id)
    {
        $data = Hasil_Mfisik::where('id_fisik', $id)->get();
        echo json_encode($data);
    }

    function hapushasillab($id)
    {
        Hasil_Mlab::where('id', $id)->delete();
        echo json_encode("Berhasil hapus hasil laboratorium");
    }

    function hapushasilradio($id)
    {
        Hasil_Mradio::where('id', $id)->delete();
        echo json_encode("Berhasil hapus hasil radio");
    }

    function hapushasilelektro($id)
    {
        Hasil_Melektro::where('id', $id)->delete();
        echo json_encode("Berhasil hapus hasil elektromedis");
    }

    function hapushasilfisik($id)
    {
        Hasil_Mfisik::where('id', $id)->delete();
        echo json_encode("Berhasil hapus hasil fisik");
    }
}
